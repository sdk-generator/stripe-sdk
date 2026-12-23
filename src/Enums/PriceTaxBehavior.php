<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PriceTaxBehavior: string
{
    case Exclusive = 'exclusive';
    case Inclusive = 'inclusive';
    case Unspecified = 'unspecified';
}
