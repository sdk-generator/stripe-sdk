<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum TaxBehavior2: string
{
    case Exclusive = 'exclusive';
    case Inclusive = 'inclusive';
    case Unspecified = 'unspecified';
}
