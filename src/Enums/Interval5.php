<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Interval5: string
{
    case Day = 'day';
    case Month = 'month';
    case Week = 'week';
    case Year = 'year';
}
