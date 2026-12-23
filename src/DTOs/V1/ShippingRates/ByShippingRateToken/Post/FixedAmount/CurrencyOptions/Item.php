<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\ShippingRates\ByShippingRateToken\Post\FixedAmount\CurrencyOptions;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\ShippingRates\ByShippingRateToken\Post\FixedAmount\CurrencyOptions\ItemTaxBehavior;

final class Item extends DTO
{
    public int $amount;

    public ItemTaxBehavior $tax_behavior;
}
