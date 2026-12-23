<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Payouts;

enum PostMethod: string
{
    case Instant = 'instant';
    case Standard = 'standard';
}
