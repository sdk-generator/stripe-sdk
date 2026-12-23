<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum CurrencyOptionTaxBehavior: string
{
    case Exclusive = 'exclusive';
    case Inclusive = 'inclusive';
    case Unspecified = 'unspecified';
}
