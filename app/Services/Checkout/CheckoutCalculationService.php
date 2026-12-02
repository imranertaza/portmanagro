<?php

namespace App\Services\Checkout;

use App\Models\Product;
use App\Models\ProductFreeDelivery;
use App\Models\ShippingMethod;
use App\Models\ShippingSetting;
use App\Services\Offer\OfferCalculateService;
use App\Services\Shipping\FlatShippingService;
use App\Services\Shipping\WeightShippingService;
use App\Services\Shipping\ZoneRateShippingService;
use App\Services\Shipping\ZoneShippingService;

class CheckoutCalculationService
{
    public function __construct(
        private ZoneShippingService $zoneService,
        private FlatShippingService $flatService,
        private WeightShippingService $weightService,
        private ZoneRateShippingService $zoneRateService,
        private OfferCalculateService $offerService
    ) {
    }

    /**
     * Revalidate session cart items, option ownership, stock, and DB prices.
     *
     * @return array{cart: array, removed: array, adjusted: array, updated: bool}
     */
    public function revalidateCart(array $cart): array
    {
        $validated = [];
        $removed = [];
        $adjusted = [];
        $updated = false;

        foreach ($cart as $cartKey => $item) {
            $productId = (int) ($item['id'] ?? 0);
            $requestedQty = max(1, (int) ($item['quantity'] ?? 1));
            if ($productId <= 0) {
                $removed[] = ['key' => $cartKey, 'reason' => 'Invalid product'];
                $updated = true;
                continue;
            }

            $product = Product::with(['special', 'productOptions.option', 'productOptions.optionValue', 'freeDelivery'])->find($productId);
            if (!$product || (int) $product->status !== 1 || (int) $product->quantity <= 0) {
                $removed[] = ['key' => $cartKey, 'product_id' => $productId, 'reason' => 'Product unavailable or out of stock'];
                $updated = true;
                continue;
            }

            $qty = $requestedQty;
            if ($qty > (int) $product->quantity) {
                $qty = (int) $product->quantity;
                $adjusted[] = ['key' => $cartKey, 'product_id' => $productId, 'requested' => $requestedQty, 'adjusted' => $qty];
                $updated = true;
            }

            $resolved = $this->resolveValidatedOptions($product, is_array($item['options'] ?? null) ? $item['options'] : []);
            $options = $resolved['options'];
            $optionPriceDiff = $resolved['price_diff'];

            $effectivePrice = from_paisa(max(0, to_paisa($product->final_price) + to_paisa($optionPriceDiff)));
            $originalPrice = from_paisa(max(0, to_paisa($product->price) + to_paisa($optionPriceDiff)));
            $specialPrice = $product->special_price !== null
                ? from_paisa(max(0, to_paisa($product->special_price) + to_paisa($optionPriceDiff)))
                : null;

            if (
                !isset($item['price']) ||
                round((float) $item['price'], 2) !== $effectivePrice ||
                round((float) ($item['option_price_diff'] ?? 0), 2) !== round($optionPriceDiff, 2)
            ) {
                $updated = true;
            }

            ksort($options);
            $normalizedKey = !empty($options)
                ? $product->id . '_' . implode('_', array_keys($options))
                : (string) $product->id;

            if ($normalizedKey !== (string) $cartKey) {
                $updated = true;
            }

            if (isset($validated[$normalizedKey])) {
                $combinedQty = min((int) $product->quantity, $validated[$normalizedKey]['quantity'] + $qty);
                $validated[$normalizedKey]['quantity'] = $combinedQty;
                $updated = true;
            } else {
                $validated[$normalizedKey] = [
                    'id'                => $product->id,
                    'name'              => $product->name,
                    'quantity'          => $qty,
                    'price'             => $effectivePrice,
                    'original_price'    => $originalPrice,
                    'special_price'     => $specialPrice,
                    'option_price_diff' => round($optionPriceDiff, 2),
                    'image'             => $item['image'] ?? ($product->main_image ? getImageUrl($product->main_image) : theme_asset('img/Air-Purify.png')),
                    'model'             => $product->model,
                    'options'           => $options,
                    'free_delivery'     => (bool) $product->freeDelivery,
                ];
            }
        }

        return [
            'cart'     => $validated,
            'removed'  => $removed,
            'adjusted' => $adjusted,
            'updated'  => $updated,
        ];
    }

    /**
     * Validate option value IDs against ProductOption ownership and compute option price diff.
     *
     * @return array{options: array, price_diff: float, invalid_option_ids: array}
     */
    public function resolveValidatedOptions(Product $product, array $optionsInput): array
    {
        $options = [];
        $optionPriceDiff = 0.0;
        $invalidOptionIds = [];

        $hasAvailableOptions = $product->productOptions && $product->productOptions->count() > 0;
        if (!$hasAvailableOptions || empty($optionsInput)) {
            return [
                'options'            => [],
                'price_diff'         => 0.0,
                'invalid_option_ids' => !empty($optionsInput) ? array_keys($optionsInput) : [],
            ];
        }

        foreach ($optionsInput as $valueId => $optData) {
            $valId = is_array($optData) ? (int) ($optData['value_id'] ?? $valueId) : (int) $valueId;
            if ($valId <= 0) {
                continue;
            }

            $po = $product->productOptions->firstWhere('option_value_id', $valId);
            if (!$po) {
                $invalidOptionIds[] = $valId;
                continue;
            }

            $priceMod = (float) ($po->price ?? 0);
            $prefix = in_array($po->price_prefix, ['+', '-'], true) ? $po->price_prefix : '+';
            if ($prefix === '-') {
                $optionPriceDiff -= $priceMod;
            } else {
                $optionPriceDiff += $priceMod;
            }

            $options[$valId] = [
                'option_id'    => (int) $po->option_id,
                'value_id'     => $valId,
                'name'         => trim(is_array($optData) ? ($optData['name'] ?? ($po->option->name ?? 'Option')) : ($po->option->name ?? 'Option')),
                'value'        => trim(is_array($optData) ? ($optData['value'] ?? ($po->optionValue->name ?? '')) : ($po->optionValue->name ?? '')),
                'price'        => $priceMod,
                'price_prefix' => $prefix,
            ];
        }

        ksort($options);

        return [
            'options'            => $options,
            'price_diff'         => round($optionPriceDiff, 2),
            'invalid_option_ids' => $invalidOptionIds,
        ];
    }

    /**
     * Authoritative subtotal, shipping, discount, and grand total calculation.
     */
    public function calculateTotals(
        array $cart,
        array $shippingParams = [],
        ?object $appliedCoupon = null,
        bool $allowEmptyCartShippingPreview = false
    ): array {
        $subtotalPaisa = (int) collect($cart)->sum(fn($i) => to_paisa($i['price'] ?? 0) * ((int) ($i['quantity'] ?? 1)));
        $subtotal = from_paisa($subtotalPaisa);
        $isFreeDelivery = $this->checkCartFreeDelivery($cart, $subtotal);

        $methodCode = strtolower((string) ($shippingParams['shipping_method'] ?? 'zone'));
        $cityId = $shippingParams['city_id'] ?? null;
        $countryId = $shippingParams['country_id'] ?? null;
        $zoneId = $shippingParams['shipping_zone_id'] ?? null;

        $shippingMethod = ShippingMethod::where('code', $methodCode)->where('status', 1)->first();
        if (!$shippingMethod) {
            return [
                'success'          => false,
                'message'          => 'The selected shipping method is invalid or unavailable.',
                'subtotal'         => $subtotal,
                'shipping_charge'  => 0.00,
                'coupon_discount'  => 0.00,
                'offer_discount'   => 0.00,
                'discount'         => 0.00,
                'grand_total'      => $subtotal,
                'is_free_delivery' => $isFreeDelivery,
                'shipping_method'  => null,
                'zone_setting'     => null,
                'selected_zone_id' => $zoneId,
            ];
        }

        $shippingCharge = 0.00;
        $zoneSetting = null;

        if ($isFreeDelivery) {
            $shippingCharge = 0.00;
        } elseif (!empty($cart) || $allowEmptyCartShippingPreview) {
            if ($methodCode === 'flat') {
                $shippingCharge = $this->flatService->getSettings()->calculateShipping();
                if (empty($cart) && $allowEmptyCartShippingPreview) {
                    $setting = ShippingSetting::where('shipping_method_id', $shippingMethod->id)->where('label', 'flat_rate_price')->first();
                    $shippingCharge = $setting && $setting->value !== '' ? (float) $setting->value : 0.00;
                }
            } elseif ($methodCode === 'zone') {
                if (!empty($zoneId)) {
                    $zoneSetting = ShippingSetting::where('shipping_method_id', $shippingMethod->id)
                        ->where('id', $zoneId)
                        ->first();
                }
                if (!$zoneSetting && !empty($cityId)) {
                    $isDhaka = ((string) $cityId === '322' || str_contains(strtolower((string) $cityId), 'dhaka'));
                    $zoneSetting = ShippingSetting::where('shipping_method_id', $shippingMethod->id)
                        ->where('label', $isDhaka ? 'in_dhaka' : 'out_dhaka')
                        ->first();
                }
                if (!$zoneSetting) {
                    $zoneSetting = ShippingSetting::where('shipping_method_id', $shippingMethod->id)->first();
                }

                $shippingCharge = $this->zoneService->getSettings()->calculateShipping(
                    $zoneSetting ? $zoneSetting->id : ($zoneId ?: $cityId),
                    $allowEmptyCartShippingPreview
                );
            } elseif ($methodCode === 'weight') {
                $shippingCharge = $this->weightService->getSettings()->calculateShipping();
            } elseif ($methodCode === 'zone_rate') {
                $shippingCharge = $this->zoneRateService->getSettings($cityId, $countryId)->calculateShipping();
            } else {
                $setting = ShippingSetting::where('shipping_method_id', $shippingMethod->id)->first();
                $shippingCharge = $setting ? (float) $setting->value : 0.00;
            }
        }

        $shippingPaisa = max(0, to_paisa($shippingCharge));
        $shippingCharge = from_paisa($shippingPaisa);

        $couponDiscountPaisa = to_paisa($this->calculateCouponDiscount($subtotal, $shippingCharge, $appliedCoupon));

        $geoZoneId = $this->zoneRateService->getGeoZoneId($countryId, $cityId);
        $offerResult = !empty($cart)
            ? $this->offerService->calculateOfferDiscount($cart, $shippingCharge, $geoZoneId)
            : ['total_offer_discount' => 0.00];
        $offerDiscountPaisa = max(0, to_paisa($offerResult['total_offer_discount'] ?? 0.00));

        $totalDiscountPaisa = min($couponDiscountPaisa + $offerDiscountPaisa, $subtotalPaisa + $shippingPaisa);
        $grandTotalPaisa = max(0, $subtotalPaisa + $shippingPaisa - $totalDiscountPaisa);

        $couponDiscount = from_paisa($couponDiscountPaisa);
        $offerDiscount = from_paisa($offerDiscountPaisa);
        $totalDiscount = from_paisa($totalDiscountPaisa);
        $grandTotal = from_paisa($grandTotalPaisa);

        return [
            'success'          => true,
            'subtotal'         => $subtotal,
            'shipping_charge'  => $shippingCharge,
            'coupon_discount'  => $couponDiscount,
            'offer_discount'   => $offerDiscount,
            'discount'         => $totalDiscount,
            'grand_total'      => $grandTotal,
            'is_free_delivery' => $isFreeDelivery,
            'shipping_method'  => $shippingMethod,
            'zone_setting'     => $zoneSetting,
            'selected_zone_id' => $zoneSetting ? $zoneSetting->id : $zoneId,
        ];
    }

    public function checkCartFreeDelivery(array $cart, ?float $subtotal = null): bool
    {
        if (empty($cart)) {
            return false;
        }

        foreach ($cart as $item) {
            if (!empty($item['free_delivery'])) {
                return true;
            }
        }

        $productIds = collect($cart)->pluck('id')->filter()->unique()->toArray();
        if (!empty($productIds)) {
            return ProductFreeDelivery::whereIn('product_id', $productIds)->exists();
        }

        return false;
    }

    public function calculateCouponDiscount(float $subtotal, float $shippingCharge, ?object $coupon = null): float
    {
        if (!$coupon) {
            return 0.00;
        }

        $discount = 0.00;
        if ((int) ($coupon->discount_on ?? 1) === 1) {
            $discount = (int) ($coupon->discount_type ?? 0) === 1
                ? $subtotal * ((float) $coupon->discount / 100)
                : (float) $coupon->discount;
        } else {
            $discount = (int) ($coupon->discount_type ?? 0) === 1
                ? $shippingCharge * ((float) $coupon->discount / 100)
                : (float) $coupon->discount;
            $discount = min($discount, $shippingCharge);
        }

        return round(min(max(0.00, $discount), $subtotal + $shippingCharge), 2);
    }
}
