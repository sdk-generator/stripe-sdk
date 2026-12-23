<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum TaxBehavior: string
{
    case Exclusive = 'exclusive';
    case Inclusive = 'inclusive';
}
