<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum EventTimeWindow: string
{
    case Day = 'day';
    case Hour = 'hour';
}
