<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\TaxProductResourceTaxTransactionShippingCostTaxBehavior;

final class TaxProductResourceTaxTransactionShippingCost extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public int $amount_tax;

    #[Length(max: 5000)]
    public string $shipping_rate;

    #[Required]
    public TaxProductResourceTaxTransactionShippingCostTaxBehavior $tax_behavior;

    #[Required, Length(max: 5000)]
    public string $tax_code;
}
