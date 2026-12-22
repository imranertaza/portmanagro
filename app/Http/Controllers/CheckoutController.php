<?php

namespace App\Http\Controllers;

use App\Mail\OrderPlacedMail;
use App\Events\OrderPlaced;
use Illuminate\Auth\Events\Registered;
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

        /** @var \App\Services\Checkout\CheckoutCalculationService $calcService */
        $calcService = app(\App\Services\Checkout\CheckoutCalculationService::class);
        $revalidated = $calcService->revalidateCart($cart);
        $cart = $revalidated['cart'];
        if ($revalidated['updated']) {
            if (empty($cart)) {
                session()->forget(['cart', 'applied_coupon']);
            } else {
                session()->put('cart', $cart);
            }
        }

        $zoneRateService = app(\App\Services\Shipping\ZoneRateShippingService::class);
        $zoneService = app(\App\Services\Shipping\ZoneShippingService::class);
        $flatService = app(\App\Services\Shipping\FlatShippingService::class);
        $weightService = app(\App\Services\Shipping\WeightShippingService::class);

        $isCartFreeDelivery = $this->checkCartFreeDelivery($cart);

        $countries = \App\Models\Country::active()->orderBy('name')->get();
        $selectedCity = old('payment_city', $customer ? ($customer->city ?: 'Khulna') : 'Khulna');
        $selectedCountryId = old('payment_country_id', $countries->firstWhere('iso_code_2', 'BD')->id ?? ($countries->first()->id ?? 18));
        $selectedCountryId = old(
            'payment_country_id',
            optional($countries->firstWhere('iso_code_2', 'BD'))->id
                ?? optional($countries->first())->id
        );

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

                $isDhaka = ($selectedCity == 322 || str_contains(strtolower((string) $selectedCity), 'dhaka'));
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
                        $method->cost = $setting ? (float) $setting->value : 5.00;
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
                $method->cost = $setting ? (float) $setting->value : 0.00;
                $method->description = 'Standard shipping delivery service.';
            }

            // Fallback nominal cost display if cart is empty but service has base rate configured
            if (empty($cart) && $method->cost == 0.00) {
                if ($method->code === 'zone') {
                    $setting = \App\Models\ShippingSetting::where('shipping_method_id', $method->id)->where(function ($q) use ($selectedCity) {
                        if ($selectedCity == 322 || str_contains(strtolower((string) $selectedCity), 'dhaka')) {
                            $q->where('label', 'in_dhaka');
                        } else {
                            $q->where('label', 'out_dhaka');
                        }
                    })->first();
                    $method->cost = $setting ? (float) $setting->value : ($selectedCity == 322 || str_contains(strtolower((string) $selectedCity), 'dhaka') ? 20.00 : 50.00);
                } else if ($method->code === 'flat') {
                    $setting = \App\Models\ShippingSetting::where('shipping_method_id', $method->id)->where('label', 'flat_rate_price')->first();
                    $method->cost = $setting ? (float) $setting->value : 5.00;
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
     * Redirect a guest from checkout to the customer login page using Laravel's intended URL mechanism.
     */
    public function redirectToLogin()
    {
        if (Auth::guard('customer')->check()) {
            return redirect()->route('checkout');
        }

        redirect()->setIntendedUrl(route('checkout'));

        return redirect()->route('signin');
    }

    /**
     * Handle order submission checkout.
     */

    public function postCheckout(Request $request, \App\Services\Shipping\ZoneRateShippingService $zoneRateService, \App\Services\Shipping\FlatShippingService $flatService, \App\Services\Shipping\WeightShippingService $weightService, \App\Services\Shipping\ZoneShippingService $zoneService)
    {
        // Normalize email consistently with CustomerAuthController
        $request->merge([
            'email' => \Illuminate\Support\Str::lower(trim((string) $request->input('email', ''))),
        ]);

        $isGuest = !Auth::guard('customer')->check();
        $wantsNewAccount = $isGuest && $request->boolean('new_acc_create');

        $activeCountryRule = \Illuminate\Validation\Rule::exists('countries', 'id')
            ->where(fn ($q) => $q->where('status', 1));

        $emailRules = ['required', 'email', 'max:96'];
        if ($wantsNewAccount) {
            $emailRules[] = \Illuminate\Validation\Rule::unique('customers', 'email');
        }

        $rules = [
            'email' => $emailRules,
            'phone' => 'required|string|max:32',
            'payment_country_id' => ['required', 'integer', $activeCountryRule],
            'payment_city' => 'required|string|max:128',
            'address_1' => 'required|string|max:128',
            'address_2' => 'nullable|string|max:128',
            'zip' => 'required|string|max:10',
            'shippingMethod' => 'required|string',
            'payment_method' => 'required|string',
        ];
        $messages = [
            'email.unique' => 'An account with this email already exists. Please log in instead to complete your order.',
            'password.required' => 'Please enter a password to create your account.',
            'password.min' => 'Password must be at least 6 characters.',
            'password.confirmed' => 'Password confirmation does not match.',
            'payment_country_id.required' => 'Please select your country.',
            'payment_country_id.exists' => 'Please select a valid country.',
            'shipping_country_id.required' => 'Please select a shipping country.',
            'shipping_country_id.exists' => 'Please select a valid shipping country.',
            'zip.required' => 'Please enter your postal code.',
            'zip.max' => 'Postal code may not be greater than 10 characters.',
            'shipping_postcode.required' => 'Please enter a shipping postal code.',
            'shipping_postcode.max' => 'Shipping postal code may not be greater than 10 characters.',
        ];

        if ($request->has('payment_firstname') && $request->has('payment_lastname')) {
            $rules['payment_firstname'] = 'required|string|max:32';
            $rules['payment_lastname'] = 'required|string|max:32';
        } else {
            $rules['full_name'] = 'required|string|max:64';
        }

        if ($wantsNewAccount) {
            $rules['password'] = 'required|string|min:6|confirmed';
        }

        if ($request->filled('shipping_else')) {
            $rules['shipping_firstname'] = 'required|string|max:32';
            $rules['shipping_lastname'] = 'required|string|max:32';
            $rules['shipping_phone'] = 'required|string|max:32';
            $rules['shipping_country_id'] = ['required', 'integer', $activeCountryRule];
            $rules['shipping_city'] = 'required|string|max:128';
            $rules['shipping_address_1'] = 'required|string|max:128';
            $rules['shipping_postcode'] = 'required|string|max:10';
        }

        $request->validate($rules, $messages);

        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart')->withErrors(['cart' => 'Your cart is empty.']);
        }

        /** @var \App\Services\Checkout\CheckoutCalculationService $calcService */
        $calcService = app(\App\Services\Checkout\CheckoutCalculationService::class);
        $revalidated = $calcService->revalidateCart($cart);
        $cart = $revalidated['cart'];
        if (empty($cart)) {
            session()->forget(['cart', 'applied_coupon']);
            return redirect()->route('cart')->withErrors(['cart' => 'Your cart items are no longer available.']);
        }
        if ($revalidated['updated']) {
            session()->put('cart', $cart);
        }
        if (!empty($revalidated['removed']) || !empty($revalidated['adjusted'])) {
            return back()->withErrors(['cart' => 'Some items or quantities in your cart were updated due to stock or availability changes. Please review your order and try again.'])->withInput();
        }

        $subtotal = collect($cart)->sum(function ($item) {
            return $item['price'] * $item['quantity'];
        });

        if ($request->filled('payment_firstname')) {
            $firstname = $request->payment_firstname;
            $lastname = $request->payment_lastname;
        } else {
            $parts = explode(' ', trim($request->full_name), 2);
            $firstname = $parts[0];
            $lastname = $parts[1] ?? '';
        }

        $paymentCountry = \App\Models\Country::active()->findOrFail($request->payment_country_id);
        $paymentCountryName = $paymentCountry->name;

        // Shipping address determination
        if ($request->filled('shipping_else')) {
            $shipFirst = $request->shipping_firstname;
            $shipLast = $request->shipping_lastname;
            $shipPhone = $request->shipping_phone;
            $shipCountryObj = \App\Models\Country::active()->findOrFail($request->shipping_country_id);
            $shipCountryId = $shipCountryObj->id;
            $shipCountryName = $shipCountryObj->name;
            $shipAddr1 = $request->shipping_address_1;
            $shipAddr2 = $request->shipping_address_2 ?? '';
            $shipCity = $request->shipping_city;
            $shipZip = trim((string) $request->shipping_postcode);
        } else {
            $shipFirst = $firstname;
            $shipLast = $lastname;
            $shipPhone = $request->phone;
            $shipCountryId = $paymentCountry->id;
            $shipCountryName = $paymentCountryName;
            $shipAddr1 = $request->address_1;
            $shipAddr2 = $request->address_2 ?? '';
            $shipCity = $request->payment_city;
            $shipZip = trim((string) $request->zip);
        }

        $shippingMethodCode = strtolower($request->shippingMethod);
        $zoneId = $request->input('shipping_zone_id', $request->input('zone_id'));
        $totals = $calcService->calculateTotals($cart, [
            'shipping_method' => $shippingMethodCode,
            'city_id' => $shipCity,
            'country_id' => $shipCountryId,
            'shipping_zone_id' => $zoneId,
        ], session()->get('applied_coupon'), false);

        if (empty($totals['success']) || empty($totals['shipping_method'])) {
            return back()->withErrors(['shippingMethod' => $totals['message'] ?? 'The selected shipping method is invalid or unavailable.'])->withInput();
        }

        $shippingMethod = $totals['shipping_method'];
        $shippingCharge = $totals['shipping_charge'];
        $shippingMethodName = $shippingMethod->name;
        if ($totals['is_free_delivery']) {
            $shippingMethodName .= ' (Free Delivery)';
        } elseif ($shippingMethodCode === 'zone' && !empty($totals['zone_setting'])) {
            $shippingMethodName .= ' (' . $totals['zone_setting']->title . ')';
        }

        $subtotal = $totals['subtotal'];
        $discount = $totals['discount'];
        $finalAmount = $totals['grand_total'];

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

        $order = null;
        $createdCustomer = null;

        DB::transaction(function () use ($wantsNewAccount, $coupon, $request, $cart, $firstname, $lastname, $paymentCountryName, $shipFirst, $shipLast, $shipAddr1, $shipAddr2, $shipCity, $shipZip, $shipCountryName, $shipCountryId, $shipPhone, $shippingMethodName, $shippingCharge, $paymentMethodName, $payMethodModel, $subtotal, $discount, $finalAmount, $couponCode, &$order, &$createdCustomer) {
            $customerId = Auth::guard('customer')->id();

            // --- Create Customer Account atomically with the Order when requested by a guest ---
            if ($wantsNewAccount && !$customerId) {
                $addressSummary = trim(implode(', ', array_filter([
                    $request->address_1,
                    $request->address_2 ?? '',
                    $request->payment_city,
                    trim((string) $request->zip),
                    $paymentCountryName,
                ])));

                $createdCustomer = CustomerAuthController::createCustomerAccount([
                    'firstname' => $firstname,
                    'lastname'  => $lastname,
                    'email'     => $request->email,
                    'phone'     => $request->phone,
                    'password'  => $request->password,
                    'address'   => $addressSummary !== '' ? $addressSummary : null,
                ], $request->ip(), false);

                $customerId = $createdCustomer->id;
            }

            // --- Create the Order ---
            if ($coupon) {
                $coupon->increment('total_used');
            }
            $order = \App\Models\Order::create([
                'invoice_no' => rand(100000, 999999),
                'store_id' => 1,
                'customer_id' => $customerId,
                'firstname' => $firstname,
                'lastname' => $lastname,
                'email' => $request->email,
                'telephone' => $request->phone,
                'payment_firstname' => $firstname,
                'payment_lastname' => $lastname,
                'payment_address_1' => $request->address_1,
                'payment_address_2' => $request->address_2 ?? '',
                'payment_city' => $request->payment_city,
                'payment_postcode' => trim((string) $request->zip),
                'payment_country' => $paymentCountryName,
                'payment_country_id' => $request->payment_country_id,
                'payment_phone' => $request->phone,
                'payment_email' => $request->email,
                'payment_method' => $paymentMethodName,
                'shipping_firstname' => $shipFirst,
                'shipping_lastname' => $shipLast,
                'shipping_address_1' => $shipAddr1,
                'shipping_address_2' => $shipAddr2,
                'shipping_city' => $shipCity,
                'shipping_postcode' => $shipZip,
                'shipping_country' => $shipCountryName,
                'shipping_country_id' => $shipCountryId,
                'shipping_phone' => $shipPhone,
                'shipping_method' => $shippingMethodName,
                'shipping_charge' => $shippingCharge,
                'total' => $subtotal,
                'vat' => 0,
                'discount' => $discount,
                'final_amount' => $finalAmount,
                'status' => 1,
                'payment_status' => 'Pending',
                'ip' => $request->ip(),
                'comment' => $couponCode ? 'Coupon: ' . $couponCode : '',
            ]);

            // --- Log initial Order History (Pending status) ---
            OrderHistory::create([
                'order_id' => $order->id,
                'order_status_id' => 1, // 1 = Pending
                'notify' => 0,
                'comment' => 'Order placed successfully.',
            ]);

            // --- Log Card Details if card payment info provided ---
            if ($request->filled('card_number')) {
                OrderCardDetail::create([
                    'order_id' => $order->id,
                    'payment_method_id' => $payMethodModel ? $payMethodModel->id : 0,
                    'card_name' => $request->card_name ?? '',
                    'card_number' => (int) preg_replace('/\D/', '', $request->card_number),
                    'card_expiration' => $request->card_expiration ?? '',
                    'card_cvc' => (int) ($request->card_cvc ?? 0),
                ]);
            }

            // --- Create Order Items, deduct stock, and save Options ---
            foreach ($cart as $cartKey => $item) {
                $lineTotal = from_paisa(to_paisa($item['price']) * (int) $item['quantity']);
                $orderItem = \App\Models\OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['id'],
                    'price' => from_paisa(to_paisa($item['price'])),
                    'quantity' => $item['quantity'],
                    'total_price' => $lineTotal,
                    'final_price' => $lineTotal,
                ]);

                // Deduct product stock quantity (matching cCart reference)
                Product::where('id', $item['id'])->decrement('quantity', $item['quantity']);

                // Persist selected options for this order item (matching cCart cc_order_option)
                if (!empty($item['options']) && is_array($item['options'])) {
                    foreach ($item['options'] as $optionValueId => $optionData) {
                        OrderOption::create([
                            'order_id' => $order->id,
                            'order_item_id' => $orderItem->id,
                            'product_id' => $item['id'],
                            'option_id' => $optionData['option_id'] ?? 0,
                            'option_value_id' => (int) $optionValueId,
                            'name' => $optionData['name'] ?? '',
                            'value' => $optionData['value'] ?? '',
                        ]);
                    }
                }
            }
        });

        // If a new customer account was created, fire Registered event & log them in after commit
        if ($createdCustomer) {
            event(new Registered($createdCustomer));
            Auth::guard('customer')->login($createdCustomer);
            $request->session()->regenerate();
        }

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
            $cityId = $request->input('city_id', $request->input('shipCityId'));
            $countryId = $request->input('country_id', $request->input('payment_country_id'));
            $paymethod = strtolower($request->input('shippingMethod', $request->input('shipping_method', $request->input('paymethod', 'zone'))));
            $zoneId = $request->input('shipping_zone_id', $request->input('zone_id'));

            /** @var \App\Services\Checkout\CheckoutCalculationService $calcService */
            $calcService = app(\App\Services\Checkout\CheckoutCalculationService::class);
            $cart = session()->get('cart', []);
            if (!empty($cart)) {
                $revalidated = $calcService->revalidateCart($cart);
                $cart = $revalidated['cart'];
                if ($revalidated['updated']) {
                    if (empty($cart)) {
                        session()->forget(['cart', 'applied_coupon']);
                    } else {
                        session()->put('cart', $cart);
                    }
                }
            }

            $totals = $calcService->calculateTotals($cart, [
                'shipping_method' => $paymethod,
                'city_id' => $cityId,
                'country_id' => $countryId,
                'shipping_zone_id' => $zoneId,
            ], session()->get('applied_coupon'), true);

            if (empty($totals['success'])) {
                return response()->json([
                    'success' => false,
                    'message' => $totals['message'] ?? 'The selected shipping method is invalid or unavailable.'
                ], 400);
            }

            $charge = $totals['shipping_charge'];
            $subtotal = $totals['subtotal'];
            $totalDiscount = $totals['discount'];
            $grandTotal = $totals['grand_total'];
            $resolvedZoneId = $totals['selected_zone_id'];

            return response()->json([
                'success' => true,
                'charge' => $charge,
                'formatted_charge' => $charge > 0 ? format_taka($charge) : 'Free',
                'discount' => $totalDiscount,
                'formatted_discount' => format_taka($totalDiscount),
                'subtotal' => $subtotal,
                'formatted_subtotal' => format_taka($subtotal),
                'grand_total' => $grandTotal,
                'formatted_total' => format_taka($grandTotal),
                'selected_zone_id' => $resolvedZoneId,
            ]);
        } catch (\Throwable $e) {
            Log::error('getShippingRate error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Unable to calculate shipping rate: ' . $e->getMessage(),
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
            'success' => true,
            'message' => 'Coupon removed successfully.',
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
                    $discount = (float) $coupon->discount;
                }
            } else { // Shipping
                if ($coupon->discount_type == 1) {
                    $discount = $shippingCharge * ($coupon->discount / 100);
                } else {
                    $discount = (float) $coupon->discount;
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
        return app(\App\Services\Checkout\CheckoutCalculationService::class)->checkCartFreeDelivery((array) $cart);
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
