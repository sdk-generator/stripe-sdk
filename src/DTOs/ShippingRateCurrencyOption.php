<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\ShippingRateCurrencyOptionTaxBehavior;

final class ShippingRateCurrencyOption extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public ShippingRateCurrencyOptionTaxBehavior $tax_behavior;
}
