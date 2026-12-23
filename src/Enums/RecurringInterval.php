<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum RecurringInterval: string
{
    case Day = 'day';
    case Month = 'month';
    case Week = 'week';
    case Year = 'year';
}
