<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\ShippingRates\ByShippingRateToken\Post\FixedAmount\CurrencyOptions;

enum ItemTaxBehavior: string
{
    case Exclusive = 'exclusive';
    case Inclusive = 'inclusive';
    case Unspecified = 'unspecified';
}
