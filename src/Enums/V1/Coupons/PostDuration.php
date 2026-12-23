<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Coupons;

enum PostDuration: string
{
    case Forever = 'forever';
    case Once = 'once';
    case Repeating = 'repeating';
}
