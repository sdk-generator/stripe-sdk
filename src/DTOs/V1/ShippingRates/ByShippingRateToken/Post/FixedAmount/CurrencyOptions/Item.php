<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\ShippingRates\ByShippingRateToken\Post\FixedAmount\CurrencyOptions;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\CurrencyOptionTaxBehavior;

final class Item extends DTO
{
    public int $amount;

    public CurrencyOptionTaxBehavior $tax_behavior;
}
