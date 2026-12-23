<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\ShippingRates\ByShippingRateToken;

enum PostTaxBehavior: string
{
    case Exclusive = 'exclusive';
    case Inclusive = 'inclusive';
    case Unspecified = 'unspecified';
}
