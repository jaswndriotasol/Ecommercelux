<?php

namespace App\Services;

class CjPricingService
{
    /**
     * Calculate selling price from CJ cost (USD → INR + markup)
     */
    public function calculateSellPrice(float $cjPriceUsd): float
    {
        $rate    = config('cj.currency.usd_to_inr', 83);
        $costInr = $cjPriceUsd * $rate;

        $type  = config('cj.pricing.markup_type', 'percentage');
        $value = (float) config('cj.pricing.markup_value', 150);

        $sellPrice = $type === 'percentage'
            ? $costInr * (1 + $value / 100)
            : $costInr + $value;

        return config('cj.pricing.round_price') ? $this->roundPrice($sellPrice) : round($sellPrice, 2);
    }

    /**
     * Round to nearest .99 for psychological pricing
     * e.g. 1243 → 1249, 856 → 849
     */
    private function roundPrice(float $price): float
    {
        $rounded = ceil($price / 50) * 50;
        return $rounded - 1; // e.g. 1250 → 1249
    }

    /**
     * Calculate profit in INR
     */
    public function calculateProfit(float $cjPriceUsd, float $sellPrice): float
    {
        $costInr = $cjPriceUsd * config('cj.currency.usd_to_inr', 83);
        return round($sellPrice - $costInr, 2);
    }

    /**
     * Calculate profit margin percentage
     */
    public function calculateMargin(float $cjPriceUsd, float $sellPrice): float
    {
        $costInr = $cjPriceUsd * config('cj.currency.usd_to_inr', 83);
        if ($costInr <= 0) return 0;
        return round((($sellPrice - $costInr) / $sellPrice) * 100, 1);
    }
}
