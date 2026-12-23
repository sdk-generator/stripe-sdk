<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PaymentSchedule: string
{
    case Combined = 'combined';
    case Interval = 'interval';
    case Sporadic = 'sporadic';
}
