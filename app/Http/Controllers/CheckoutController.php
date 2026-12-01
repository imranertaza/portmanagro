<?php

namespace App\Http\Controllers;

use App\Mail\OrderPlacedMail;
use App\Events\OrderPlaced;
use App\Models\Coupon;
use App\Models\Customer;
use App\Models\OrderCardDetail;
use App\Models\OrderHistory;
use App\Models\OrderOption;
use App\Models\Product;
use App\Models\Setting;
use App\Services\Mail\OrderMailService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class CheckoutController extends Controller
{
    /**
     * Display checkout page.
     */

    public function checkout()
    {
        $customer = null;
        if (Auth::guard('customer')->check()) {
            $customer = Customer::find(Auth::guard('customer')->id());
        }
        $cart = session()->get('cart', []);

        // Refresh cart items with latest prices/specials
        $cartUpdated = false;
        foreach ($cart as $key => &$item) {
            $product = Product::with('special')->find($item['id']);
            if ($product) {
                $optDiff = (float) ($item['option_price_diff'] ?? 0);
                $effectivePrice = max(0, (float) $product->final_price + $optDiff);
                $originalPrice = max(0, (float) $product->price + $optDiff);
                $specialPrice = $product->special_price !== null ? max(0, (float) $product->special_price + $optDiff) : null;

                if (!isset($item['price']) || (float)$item['price'] != $effectivePrice) {
                    $item['price'] = $effectivePrice;
                    $item['original_price'] = $originalPrice;
                    $item['special_price'] = $specialPrice;
                    $cartUpdated = true;
                }
            }
        }
        unset($item);
        if ($cartUpdated) {
            session()->put('cart', $cart);
        }

        $zoneRateService = app(\App\Services\Shipping\ZoneRateShippingService::class);
        $zoneService     = app(\App\Services\Shipping\ZoneShippingService::class);
        $flatService     = app(\App\Services\Shipping\FlatShippingService::class);
        $weightService   = app(\App\Services\Shipping\WeightShippingService::class);

        $isCartFreeDelivery = $this->checkCartFreeDelivery($cart);

        $countries = \App\Models\Country::active()->orderBy('name')->get();
        $selectedCity = old('payment_city', $customer ? ($customer->city ?: 'Khulna') : 'Khulna');
        $selectedCountryId = old('payment_country_id', $countries->firstWhere('iso_code_2', 'BD')->id ?? ($countries->first()->id ?? 18));

        $shippingMethods = \App\Models\ShippingMethod::where('status', 1)->get()->map(function ($method) use ($zoneRateService, $zoneService, $flatService, $weightService, $isCartFreeDelivery, $selectedCity, $selectedCountryId, $cart) {
            if ($isCartFreeDelivery) {
                $method->cost = 0.00;
                $method->description = 'Free Delivery applied on your order.';
                return $method;
            }

            if ($method->code === 'zone_rate') {
                $method->cost = $zoneRateService->getSettings($selectedCity, $selectedCountryId)->calculateShipping();
                $method->description = 'Zone Rate delivery calculated based on weight, item count, or location price.';
            } else if ($method->code === 'zone') {
                $method->zones = \App\Models\ShippingSetting::where('shipping_method_id', $method->id)->get();
                $method->description = 'Zone Based Shipping (Inside Dhaka vs Outside Dhaka).';

                $isDhaka = ($selectedCity == 322 || str_contains(strtolower((string)$selectedCity), 'dhaka'));
                $matchedZone = $method->zones->first(function ($z) use ($isDhaka) {
                    return $isDhaka ? ($z->label === 'in_dhaka' || str_contains(strtolower($z->title), 'inside'))
                                    : ($z->label === 'out_dhaka' || str_contains(strtolower($z->title), 'outside'));
                }) ?? $method->zones->first();

                $method->selected_zone_id = old('shipping_zone_id', $matchedZone ? $matchedZone->id : null);

                if (!$isCartFreeDelivery) {
                    $method->cost = $zoneService->getSettings()->calculateShipping($method->selected_zone_id ?: $selectedCity);
                    if (empty($cart) && $method->cost == 0.00 && $matchedZone) {
                        $method->cost = (float) $matchedZone->value;
                    }
                }
            } else if ($method->code === 'flat') {
                $setting = \App\Models\ShippingSetting::where('shipping_method_id', $method->id)->where('label', 'flat_rate_price')->first();
                $method->settings = $setting;
                $method->description = 'Flat Rate Shipping for standard delivery.';
                if (!$isCartFreeDelivery) {
                    $method->cost = $flatService->getSettings()->calculateShipping();
                    if (empty($cart) && $method->cost == 0.00) {
                        $method->cost = $setting ? (float)$setting->value : 5.00;
                    }
                }
            } else if ($method->code === 'weight') {
                $method->weight_settings = \App\Models\WeightShippingSetting::where('shipping_method_id', $method->id)->orderBy('label')->get();
                $method->description = 'Weight Based Shipping for item packages.';
                if (!$isCartFreeDelivery) {
                    $method->cost = $weightService->getSettings()->calculateShipping();
                }
            } else {
                $setting = \App\Models\ShippingSetting::where('shipping_method_id', $method->id)->first();
                $method->cost = $setting ? (float)$setting->value : 0.00;
                $method->description = 'Standard shipping delivery service.';
            }

            // Fallback nominal cost display if cart is empty but service has base rate configured
            if (empty($cart) && $method->cost == 0.00) {
                if ($method->code === 'zone') {
                    $setting = \App\Models\ShippingSetting::where('shipping_method_id', $method->id)->where(function($q) use ($selectedCity) {
                        if ($selectedCity == 322 || str_contains(strtolower((string)$selectedCity), 'dhaka')) {
                            $q->where('label', 'in_dhaka');
                        } else {
                            $q->where('label', 'out_dhaka');
                        }
                    })->first();
                    $method->cost = $setting ? (float)$setting->value : ($selectedCity == 322 || str_contains(strtolower((string)$selectedCity), 'dhaka') ? 20.00 : 50.00);
                } else if ($method->code === 'flat') {
                    $setting = \App\Models\ShippingSetting::where('shipping_method_id', $method->id)->where('label', 'flat_rate_price')->first();
                    $method->cost = $setting ? (float)$setting->value : 5.00;
                }
            }

            return $method;
        });

        $subtotal = collect($cart)->sum(function ($item) {
            return $item['price'] * $item['quantity'];
        });
        $defaultShippingCost = count($shippingMethods) > 0 ? $shippingMethods[0]->cost : 0.00;
        $discount = $this->calculateDiscount($subtotal, $defaultShippingCost);

        $paymentMethods = \App\Models\PaymentMethod::active()->orderBy('id')->get();

        return \theme_view('checkout', compact('customer', 'cart', 'shippingMethods', 'discount', 'paymentMethods', 'countries', 'isCartFreeDelivery', 'defaultShippingCost', 'subtotal'));
    }

    /**
     * Handle order submission checkout.
     */

    public function postCheckout(Request $request, \App\Services\Shipping\ZoneRateShippingService $zoneRateService, \App\Services\Shipping\FlatShippingService $flatService, \App\Services\Shipping\WeightShippingService $weightService, \App\Services\Shipping\ZoneShippingService $zoneService)
    {
        $rules = [
            'email'              => 'required|email|max:96',
            'phone'              => 'required|string|max:32',
            'payment_country_id' => 'required|integer',
            'payment_city'       => 'required|string|max:128',
            'address_1'          => 'required|string|max:128',
            'address_2'          => 'nullable|string|max:128',
            'zip'                => 'required|string|max:10',
            'shippingMethod'     => 'required|string',
            'payment_method'     => 'required|string',
        ];

        if ($request->has('payment_firstname') && $request->has('payment_lastname')) {
            $rules['payment_firstname'] = 'required|string|max:32';
            $rules['payment_lastname']  = 'required|string|max:32';
        } else {
            $rules['full_name'] = 'required|string|max:64';
        }

        if ($request->filled('new_acc_create')) {
            $rules['password'] = 'required|string|min:6';
        }

        if ($request->filled('shipping_else')) {
            $rules['shipping_firstname']  = 'required|string|max:32';
            $rules['shipping_lastname']   = 'required|string|max:32';
            $rules['shipping_phone']      = 'required|string|max:32';
            $rules['shipping_country_id'] = 'required|integer';
            $rules['shipping_city']       = 'required|string|max:128';
            $rules['shipping_address_1']  = 'required|string|max:128';
            $rules['shipping_postcode']   = 'required|string|max:10';
        }

        $request->validate($rules);

        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart')->withErrors(['cart' => 'Your cart is empty.']);
        }

        // Re-verify cart items with current prices/specials
        foreach ($cart as $key => &$item) {
            $product = Product::with('special')->find($item['id']);
            if ($product) {
                $optDiff = (float) ($item['option_price_diff'] ?? 0);
                $effectivePrice = max(0, (float) $product->final_price + $optDiff);
                $item['price'] = $effectivePrice;
                $item['original_price'] = max(0, (float) $product->price + $optDiff);
                $item['special_price'] = $product->special_price !== null ? (float) $product->special_price + $optDiff : null;
            }
        }
        unset($item);
        session()->put('cart', $cart);

        // Account creation if requested and user is guest
        if ($request->filled('new_acc_create') && !Auth::guard('customer')->check()) {
            if ($request->filled('payment_firstname')) {
                $cFirst = $request->payment_firstname;
                $cLast  = $request->payment_lastname;
            } else {
                $parts = explode(' ', trim($request->full_name), 2);
                $cFirst = $parts[0];
                $cLast  = $parts[1] ?? '';
            }

            $existingCustomer = Customer::where('email', $request->email)->first();
            if (!$existingCustomer) {
                $customer = Customer::create([
                    'firstname'  => $cFirst,
                    'lastname'   => $cLast,
                    'email'      => $request->email,
                    'phone'      => $request->phone,
                    'password'   => Hash::make($request->password),
                    'salt'       => substr(md5(uniqid()), 0, 9),
                    'ip'         => $request->ip(),
                    'status'     => 1,
                ]);

                Auth::guard('customer')->login($customer);
            }
        }

        $subtotal = collect($cart)->sum(function ($item) {
            return $item['price'] * $item['quantity'];
        });

        if ($request->filled('payment_firstname')) {
            $firstname = $request->payment_firstname;
            $lastname  = $request->payment_lastname;
        } else {
            $parts = explode(' ', trim($request->full_name), 2);
            $firstname = $parts[0];
            $lastname  = $parts[1] ?? '';
        }

        $paymentCountry = \App\Models\Country::find($request->payment_country_id);
        $paymentCountryName = $paymentCountry ? $paymentCountry->name : 'United States';

        // Shipping address determination
        if ($request->filled('shipping_else')) {
            $shipFirst       = $request->shipping_firstname;
            $shipLast        = $request->shipping_lastname;
            $shipPhone       = $request->shipping_phone;
            $shipCountryId   = $request->shipping_country_id;
            $shipCountryObj  = \App\Models\Country::find($shipCountryId);
            $shipCountryName = $shipCountryObj ? $shipCountryObj->name : $paymentCountryName;
            $shipAddr1       = $request->shipping_address_1;
            $shipAddr2       = $request->shipping_address_2 ?? '';
            $shipCity        = $request->shipping_city;
            $shipZip         = $request->shipping_postcode;
        } else {
            $shipFirst       = $firstname;
            $shipLast        = $lastname;
            $shipPhone       = $request->phone;
            $shipCountryId   = $request->payment_country_id;
            $shipCountryName = $paymentCountryName;
            $shipAddr1       = $request->address_1;
            $shipAddr2       = $request->address_2 ?? '';
            $shipCity        = $request->payment_city;
            $shipZip         = $request->zip;
        }

        $shippingMethodCode = strtolower($request->shippingMethod);
        $shippingMethod = \App\Models\ShippingMethod::where('code', $shippingMethodCode)
            ->where('status', 1)
            ->first();

        if (!$shippingMethod) {
            return back()->withErrors(['shippingMethod' => 'The selected shipping method is invalid or unavailable.'])->withInput();
        }

        $shippingCharge = 0.00;
        $shippingMethodName = $shippingMethod->name;

        $isCartFreeDelivery = $this->checkCartFreeDelivery($cart);

        if ($isCartFreeDelivery) {
            $shippingCharge = 0.00;
            $shippingMethodName .= ' (Free Delivery)';
        } else if ($shippingMethodCode === 'flat') {
            $shippingCharge = $flatService->getSettings()->calculateShipping();
        } else if ($shippingMethodCode === 'zone') {
            $zoneId = $request->input('shipping_zone_id', $request->input('zone_id'));
            $zoneSetting = $zoneId ? \App\Models\ShippingSetting::where('shipping_method_id', $shippingMethod->id)->where('id', $zoneId)->first() : null;
            $shippingCharge = $zoneService->getSettings()->calculateShipping($zoneId ?: $shipCity);
            if ($zoneSetting) {
                $shippingMethodName .= ' (' . $zoneSetting->title . ')';
            }
        } else if ($shippingMethodCode === 'weight') {
            $shippingCharge = $weightService->getSettings()->calculateShipping();
        } else if ($shippingMethodCode === 'zone_rate') {
            $shippingCharge = $zoneRateService->getSettings($shipCity, $shipCountryId)->calculateShipping();
        } else {
            $setting = \App\Models\ShippingSetting::where('shipping_method_id', $shippingMethod->id)->first();
            $shippingCharge = $setting ? (float) $setting->value : 0.00;
        }

        $discount = $this->calculateDiscount($subtotal, $shippingCharge);
        $finalAmount = max(0, $subtotal + $shippingCharge - $discount);

        // Validate active payment method
        $paymentMethodSelected = $request->payment_method;
        if (empty($paymentMethodSelected)) {
            $defaultPaymentMethod = \App\Models\PaymentMethod::active()->orderBy('id')->first();
            $paymentMethodSelected = $defaultPaymentMethod ? $defaultPaymentMethod->name : null;
        }

        $payMethodModel = \App\Models\PaymentMethod::active()
            ->where(function ($q) use ($paymentMethodSelected) {
                $q->where('name', $paymentMethodSelected)
                  ->orWhere('code', $paymentMethodSelected);
            })
            ->first();

        if (!$payMethodModel) {
            return back()->withErrors(['payment_method' => 'The selected payment method is invalid or unavailable.'])->withInput();
        }

        $paymentMethodName = $payMethodModel->name;

        // Wallet Balance check matching cCart reference
        $isWalletPayment = strtolower($payMethodModel->code) === 'u_wallet';

        if ($isWalletPayment) {
            if (!Auth::guard('customer')->check()) {
                return back()->withErrors(['payment_method' => 'Please login to pay using your wallet.'])->withInput();
            }
            $customerRecord = \App\Models\Customer::find(Auth::guard('customer')->id());
            if (!$customerRecord || $customerRecord->balance < $finalAmount) {
                return back()->withErrors(['payment_method' => 'Not enough balance'])->withInput();
            }
        }

        $coupon = session()->get('applied_coupon');
        $couponCode = $coupon ? $coupon->code : '';

        if ($coupon) {
            $coupon->increment('total_used');
        }

        $order = null;

        DB::transaction(function () use (
            $request,
            $cart,
            $firstname,
            $lastname,
            $paymentCountryName,
            $shipFirst,
            $shipLast,
            $shipAddr1,
            $shipAddr2,
            $shipCity,
            $shipZip,
            $shipCountryName,
            $shipCountryId,
            $shipPhone,
            $shippingMethodName,
            $shippingCharge,
            $paymentMethodName,
            $payMethodModel,
            $subtotal,
            $discount,
            $finalAmount,
            $couponCode,
            &$order
        ) {
            // --- Create the Order ---
            $order = \App\Models\Order::create([
                'invoice_no'           => rand(100000, 999999),
                'store_id'             => 1,
                'customer_id'          => Auth::guard('customer')->id(),
                'firstname'            => $firstname,
                'lastname'             => $lastname,
                'email'                => $request->email,
                'telephone'            => $request->phone,
                'payment_firstname'    => $firstname,
                'payment_lastname'     => $lastname,
                'payment_address_1'    => $request->address_1,
                'payment_address_2'    => $request->address_2 ?? '',
                'payment_city'         => $request->payment_city,
                'payment_postcode'     => $request->zip,
                'payment_country'      => $paymentCountryName,
                'payment_country_id'   => $request->payment_country_id,
                'payment_phone'        => $request->phone,
                'payment_email'        => $request->email,
                'payment_method'       => $paymentMethodName,
                'shipping_firstname'   => $shipFirst,
                'shipping_lastname'    => $shipLast,
                'shipping_address_1'   => $shipAddr1,
                'shipping_address_2'   => $shipAddr2,
                'shipping_city'        => $shipCity,
                'shipping_postcode'    => $shipZip,
                'shipping_country'     => $shipCountryName,
                'shipping_country_id'  => $shipCountryId,
                'shipping_phone'       => $shipPhone,
                'shipping_method'      => $shippingMethodName,
                'shipping_charge'      => $shippingCharge,
                'total'                => $subtotal,
                'vat'                  => 0,
                'discount'             => $discount,
                'final_amount'         => $finalAmount,
                'status'               => 1,
                'payment_status'       => 'Pending',
                'ip'                   => $request->ip(),
                'comment'              => $couponCode ? 'Coupon: ' . $couponCode : '',
            ]);

            // --- Log initial Order History (Pending status) ---
            OrderHistory::create([
                'order_id'        => $order->id,
                'order_status_id' => 1, // 1 = Pending
                'notify'          => 0,
                'comment'         => 'Order placed successfully.',
            ]);

            // --- Log Card Details if card payment info provided ---
            if ($request->filled('card_number')) {
                OrderCardDetail::create([
                    'order_id'          => $order->id,
                    'payment_method_id' => $payMethodModel ? $payMethodModel->id : 0,
                    'card_name'         => $request->card_name ?? '',
                    'card_number'       => (int) preg_replace('/\D/', '', $request->card_number),
                    'card_expiration'   => $request->card_expiration ?? '',
                    'card_cvc'          => (int) ($request->card_cvc ?? 0),
                ]);
            }

            // --- Create Order Items, deduct stock, and save Options ---
            foreach ($cart as $cartKey => $item) {
                $orderItem = \App\Models\OrderItem::create([
                    'order_id'    => $order->id,
                    'product_id'  => $item['id'],
                    'price'       => $item['price'],
                    'quantity'    => $item['quantity'],
                    'total_price' => $item['price'] * $item['quantity'],
                    'final_price' => $item['price'] * $item['quantity'],
                ]);

                // Deduct product stock quantity (matching cCart reference)
                Product::where('id', $item['id'])->decrement('quantity', $item['quantity']);

                // Persist selected options for this order item (matching cCart cc_order_option)
                if (!empty($item['options']) && is_array($item['options'])) {
                    foreach ($item['options'] as $optionValueId => $optionData) {
                        OrderOption::create([
                            'order_id'        => $order->id,
                            'order_item_id'   => $orderItem->id,
                            'product_id'      => $item['id'],
                            'option_id'       => $optionData['option_id'] ?? 0,
                            'option_value_id' => (int) $optionValueId,
                            'name'            => $optionData['name'] ?? '',
                            'value'           => $optionData['value'] ?? '',
                        ]);
                    }
                }
            }
        });

        // Clear Cart & Coupon
        session()->forget(['cart', 'applied_coupon']);
        session()->put('last_order', $order);

        // Dispatch OrderPlaced event (Listeners handle customer invoice & admin alerts)
        OrderPlaced::dispatch($order);

        // Process payment via PaymentManager service (Matching cCart Payment Libraries)
        $request->merge(['payment_method' => $paymentMethodName]);
        $paymentManager = app(\App\Services\Payment\PaymentManager::class);
        return $paymentManager->process($order, $finalAmount, $request);
    }

    /**
     * AJAX endpoint to compute dynamic shipping charge matching cCart reference.
     */

    public function getShippingRate(Request $request, \App\Services\Shipping\ZoneRateShippingService $zoneRateService, \App\Services\Shipping\FlatShippingService $flatService, \App\Services\Shipping\WeightShippingService $weightService, \App\Services\Shipping\ZoneShippingService $zoneService, \App\Services\Offer\OfferCalculateService $offerService)
    {
        try {
            $cityId    = $request->input('city_id', $request->input('shipCityId'));
            $countryId = $request->input('country_id', $request->input('payment_country_id'));
            $paymethod = strtolower($request->input('shippingMethod', $request->input('shipping_method', $request->input('paymethod', 'zone'))));
            $zoneId    = $request->input('shipping_zone_id', $request->input('zone_id'));

            $cart = session()->get('cart', []);
            $isCartFreeDelivery = $this->checkCartFreeDelivery($cart);

            $shippingMethod = \App\Models\ShippingMethod::where('code', $paymethod)->where('status', 1)->first();
            if (!$shippingMethod) {
                return response()->json([
                    'success' => false,
                    'message' => 'The selected shipping method is invalid or unavailable.'
                ], 400);
            }

            $charge = 0.00;

            if ($isCartFreeDelivery) {
                $charge = 0.00;
            } else if ($paymethod === 'flat') {
                $charge = $flatService->getSettings()->calculateShipping();
            } else if ($paymethod === 'zone') {
                $charge = $zoneService->getSettings()->calculateShipping($zoneId ?: $cityId);
            } else if ($paymethod === 'weight') {
                $charge = $weightService->getSettings()->calculateShipping();
            } else if ($paymethod === 'zone_rate') {
                $charge = $zoneRateService->getSettings($cityId, $countryId)->calculateShipping();
            } else {
                $setting = \App\Models\ShippingSetting::where('shipping_method_id', $shippingMethod->id)->first();
                $charge = $setting ? (float) $setting->value : 0.00;
            }

            // Fallback nominal cost if cart is empty in session
            if (empty($cart) && $charge == 0.00 && !$isCartFreeDelivery) {
                if ($paymethod === 'zone') {
                    if (!empty($zoneId)) {
                        $setting = \App\Models\ShippingSetting::where('shipping_method_id', $shippingMethod->id)->where('id', $zoneId)->first();
                        $charge = $setting ? (float)$setting->value : 50.00;
                    } else {
                        $setting = \App\Models\ShippingSetting::where('shipping_method_id', $shippingMethod->id)->where(function($q) use ($cityId) {
                            if ($cityId == 322 || str_contains(strtolower((string)$cityId), 'dhaka')) {
                                $q->where('label', 'in_dhaka');
                            } else {
                                $q->where('label', 'out_dhaka');
                            }
                        })->first();
                        $charge = $setting ? (float)$setting->value : ($cityId == 322 || str_contains(strtolower((string)$cityId), 'dhaka') ? 20.00 : 50.00);
                    }
                } else if ($paymethod === 'flat') {
                    $setting = \App\Models\ShippingSetting::where('shipping_method_id', $shippingMethod->id)->where('label', 'flat_rate_price')->first();
                    $charge = $setting ? (float)$setting->value : 5.00;
                }
            }

            $subtotal = collect($cart)->sum(fn($i) => $i['price'] * $i['quantity']);

            // Calculate coupon discount
            $couponDiscount = $this->calculateDiscount($subtotal, $charge);

            // Calculate offer & promo discount matching cCart Offer_calculate library
            $geoZoneId = $zoneRateService->getGeoZoneId($countryId, $cityId);
            $offerResult = $offerService->calculateOfferDiscount($cart, $charge, $geoZoneId);

            $totalDiscount = $couponDiscount + ($offerResult['total_offer_discount'] ?? 0);
            $grandTotal = max(0, $subtotal + $charge - $totalDiscount);

            return response()->json([
                'success'            => true,
                'charge'             => $charge,
                'formatted_charge'   => $charge > 0 ? '৳' . number_format($charge, 2) : 'Free',
                'discount'           => $totalDiscount,
                'formatted_discount' => '৳' . number_format($totalDiscount, 2),
                'subtotal'           => $subtotal,
                'formatted_subtotal' => '৳' . number_format($subtotal, 2),
                'grand_total'        => $grandTotal,
                'formatted_total'    => '৳' . number_format($grandTotal, 2),
                'selected_zone_id'   => $zoneId,
            ]);
        } catch (\Throwable $e) {
            Log::error('getShippingRate error: ' . $e->getMessage());
            return response()->json([
                'success'            => false,
                'message'            => 'Unable to calculate shipping rate: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Apply coupon discount.
     */

    public function applyCoupon(Request $request)
    {
        $code = trim($request->input('coupon_code', $request->input('code', '')));

        if (empty($code)) {
            return response()->json(['success' => false, 'message' => 'Please enter a valid coupon code.'], 400);
        }

        $coupon = Coupon::where('code', $code)
            ->where('status', 1)
            ->where(function ($q) {
                $today = date('Y-m-d');
                $q->whereNull('date_start')->orWhere('date_start', '<=', $today);
            })
            ->where(function ($q) {
                $today = date('Y-m-d');
                $q->whereNull('date_end')->orWhere('date_end', '>=', $today);
            })
            ->first();

        if (!$coupon) {
            return response()->json(['success' => false, 'message' => 'Invalid or expired coupon code.']);
        }

        if ($coupon->total_useable !== null && $coupon->total_used >= $coupon->total_useable) {
            return response()->json(['success' => false, 'message' => 'This coupon has reached its usage limit.']);
        }

        if ($coupon->for_registered_user == 1 && !Auth::guard('customer')->check()) {
            return response()->json(['success' => false, 'message' => 'This coupon requires a registered customer account.']);
        }

        if (Auth::guard('customer')->check()) {
            $alreadyUsed = \App\Models\Order::where('customer_id', Auth::guard('customer')->id())
                ->where('comment', 'like', '%Coupon: ' . $request->coupon_code . '%')
                ->exists();
            if ($alreadyUsed) {
                return response()->json(['success' => false, 'message' => 'You have already used this coupon code.']);
            }
        }

        session()->put('applied_coupon', $coupon);

        // Fetch cart subtotal and calculate discount value
        $cart = session()->get('cart', []);
        $subtotal = collect($cart)->sum(function ($item) {
            return $item['price'] * $item['quantity'];
        });

        $discount = $this->calculateDiscount($subtotal, 0.00);

        return response()->json([
            'success' => true,
            'message' => 'Coupon code applied successfully!',
            'discount' => $discount,
            'coupon' => $coupon
        ]);
    }

    /**
     * Remove applied coupon from session.
     */

    public function removeCoupon()
    {
        session()->forget('applied_coupon');

        $cart = session()->get('cart', []);
        $subtotal = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);

        return response()->json([
            'success'  => true,
            'message'  => 'Coupon removed successfully.',
            'subtotal' => $subtotal,
        ]);
    }

    /**
     * Helper to compute coupon discount.
     */

    private function calculateDiscount($subtotal, $shippingCharge)
    {
        $discount = 0.00;
        if (session()->has('applied_coupon')) {
            $coupon = session()->get('applied_coupon');
            if ($coupon->discount_on == 1) { // Product
                if ($coupon->discount_type == 1) { // Percentage
                    $discount = $subtotal * ($coupon->discount / 100);
                } else { // Flat
                    $discount = (float)$coupon->discount;
                }
            } else { // Shipping
                if ($coupon->discount_type == 1) {
                    $discount = $shippingCharge * ($coupon->discount / 100);
                } else {
                    $discount = (float)$coupon->discount;
                }
                if ($discount > $shippingCharge) {
                    $discount = $shippingCharge;
                }
            }
        }
        return min($discount, $subtotal + $shippingCharge);
    }

    /**
     * Helper to check if cart items qualify for Free Delivery.
     */
    private function checkCartFreeDelivery($cart): bool
    {
        if (empty($cart)) {
            return false;
        }

        $subtotal = collect($cart)->sum(function ($item) {
            return ($item['price'] ?? 0) * ($item['quantity'] ?? 1);
        });
        if ($subtotal >= 3000) {
            return true;
        }

        foreach ($cart as $item) {
            if (!empty($item['free_delivery'])) {
                return true;
            }
        }

        $productIds = collect($cart)->pluck('id')->filter()->unique()->toArray();
        if (!empty($productIds)) {
            return \App\Models\ProductFreeDelivery::whereIn('product_id', $productIds)->exists();
        }

        return false;
    }

    /**
     * Display order confirmation page.
     */

    public function orderConfirm(Request $request)
    {
        $order = null;
        $sessionOrder = session()->get('last_order');
        $sessionOrderId = is_object($sessionOrder) ? ($sessionOrder->id ?? null) : $sessionOrder;
        $customerId = Auth::guard('customer')->id();

        if ($request->filled('order_id')) {
            $candidateOrder = \App\Models\Order::find($request->order_id);
            if ($candidateOrder) {
                // Ensure order belongs to current session or authenticated customer
                $isAuthorized = false;
                if ($sessionOrderId && $sessionOrderId == $candidateOrder->id) {
                    $isAuthorized = true;
                } elseif ($customerId && $candidateOrder->customer_id == $customerId) {
                    $isAuthorized = true;
                }

                if ($isAuthorized) {
                    $order = $candidateOrder;
                    if ($request->get('payment') === 'success' || $request->has('tx')) {
                        $order->payment_status = 'Paid';
                        $order->status = 2; // Complete
                        $order->save();
                    }
                    session()->put('last_order', $order);
                }
            }
        }

        if (!$order && $sessionOrderId) {
            $order = \App\Models\Order::find($sessionOrderId);
        }

        if ($order) {
            $order->loadMissing(['items.product', 'items.options', 'orderStatus']);
        }

        return \theme_view('order-confirm', compact('order'));
    }

    /**
     * Fetch zones by country_id for checkout dropdown via AJAX.
     */

    public function getZones(Request $request)
    {
        $countryId = $request->input('country_id');
        if (!$countryId) {
            return response()->json(['success' => true, 'zones' => []]);
        }
        $zones = \App\Models\Zone::where('country_id', $countryId)->orderBy('name')->get();
        return response()->json(['success' => true, 'zones' => $zones]);
    }
}
