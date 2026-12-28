<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum CouponDuration: string
{
    case Forever = 'forever';
    case Once = 'once';
    case Repeating = 'repeating';
}
