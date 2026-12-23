<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum ShippingRateCurrencyOptionTaxBehavior: string
{
    case Exclusive = 'exclusive';
    case Inclusive = 'inclusive';
    case Unspecified = 'unspecified';
}
