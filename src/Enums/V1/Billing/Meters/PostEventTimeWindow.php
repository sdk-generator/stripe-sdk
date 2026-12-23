<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Billing\Meters;

enum PostEventTimeWindow: string
{
    case Day = 'day';
    case Hour = 'hour';
}
