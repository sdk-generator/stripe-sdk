<?php
declare(strict_types=1);

namespace StripeSDK\Enums\Billing;

enum MeterEventTimeWindow: string
{
    case Day = 'day';
    case Hour = 'hour';
}
