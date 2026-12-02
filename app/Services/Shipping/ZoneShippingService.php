<?php

namespace App\Services\Shipping;

use App\Models\ShippingMethod;
use App\Models\ShippingSetting;
use App\Models\Zone;

class ZoneShippingService
{
    private $inDhakaPrice = 60.00;
    private $outDhakaPrice = 120.00;
    private bool $hasInDhakaSetting = false;
    private bool $hasOutDhakaSetting = false;

    public function getSettings()
    {
        $this->hasInDhakaSetting = false;
        $this->hasOutDhakaSetting = false;

        $shippingMethod = ShippingMethod::where('code', 'zone')->first();
        $methodId = $shippingMethod ? $shippingMethod->id : null;

        if ($methodId) {
            $inDhaka = ShippingSetting::where('shipping_method_id', $methodId)->where('label', 'in_dhaka')->first();
            $outDhaka = ShippingSetting::where('shipping_method_id', $methodId)->where('label', 'out_dhaka')->first();

            if ($inDhaka && $inDhaka->value !== null && $inDhaka->value !== '' && is_numeric($inDhaka->value) && (float)$inDhaka->value >= 0) {
                $this->inDhakaPrice = (float) $inDhaka->value;
                $this->hasInDhakaSetting = true;
            }
            if ($outDhaka && $outDhaka->value !== null && $outDhaka->value !== '' && is_numeric($outDhaka->value) && (float)$outDhaka->value >= 0) {
                $this->outDhakaPrice = (float) $outDhaka->value;
                $this->hasOutDhakaSetting = true;
            }
        }

        return $this;
    }

    /**
     * Calculate Zone Based Shipping (Inside Dhaka vs Outside Dhaka or configured zone setting ID).
     */
    public function calculateShipping($zoneOrCityId = null, bool $allowEmptyCart = false): float
    {
        $cart = session()->get('cart', []);
        if (empty($cart) && !$allowEmptyCart) {
            return 0.00;
        }

        if (empty($zoneOrCityId)) {
            return (float) $this->outDhakaPrice;
        }

        // 1. Check if zoneOrCityId corresponds to an actual ShippingSetting record
        $shippingMethod = ShippingMethod::where('code', 'zone')->first();
        $methodId = $shippingMethod ? $shippingMethod->id : null;

        if ($methodId && (is_numeric($zoneOrCityId) || is_string($zoneOrCityId))) {
            $setting = ShippingSetting::where('shipping_method_id', $methodId)
                ->where(function ($q) use ($zoneOrCityId) {
                    if (is_numeric($zoneOrCityId)) {
                        $q->where('id', (int) $zoneOrCityId);
                    } else {
                        $q->where('label', $zoneOrCityId)->orWhere('title', $zoneOrCityId);
                    }
                })->first();

            if ($setting) {
                if ($setting->label === 'in_dhaka') {
                    return (float) $this->inDhakaPrice;
                }
                if ($setting->label === 'out_dhaka') {
                    return (float) $this->outDhakaPrice;
                }
                return (float) $setting->value;
            }
        }

        // 2. Check if city/district is Dhaka or match via Zone model
        $zoneObj = Zone::where('id', $zoneOrCityId)->orWhere('name', $zoneOrCityId)->first();
        $cityName = $zoneObj ? strtolower($zoneObj->name) : strtolower((string) $zoneOrCityId);

        // Check if city/district is Dhaka (Inside Dhaka vs Outside Dhaka - cCart Reference)
        if ($zoneOrCityId == 322 || str_contains($cityName, 'dhaka')) {
            return (float) $this->inDhakaPrice;
        }

        return (float) $this->outDhakaPrice;
    }

    /**
     * Retrieve all configured zones for Zone Based Shipping.
     */
    public function getConfiguredZones()
    {
        $shippingMethod = ShippingMethod::where('code', 'zone')->first();
        if (!$shippingMethod) {
            return collect();
        }

        return ShippingSetting::where('shipping_method_id', $shippingMethod->id)->get();
    }
}
