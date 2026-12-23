<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\TaxProductResourceTaxCalculationShippingCostTaxBreakdown;
use \StripeSDK\Enums\TaxProductResourceTaxCalculationShippingCostTaxBehavior;

final class TaxProductResourceTaxCalculationShippingCost extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public int $amount_tax;

    #[Length(max: 5000)]
    public string $shipping_rate;

    #[Required]
    public TaxProductResourceTaxCalculationShippingCostTaxBehavior $tax_behavior;

    public TaxProductResourceTaxCalculationShippingCostTaxBreakdown $tax_breakdown;

    #[Required, Length(max: 5000)]
    public string $tax_code;
}
