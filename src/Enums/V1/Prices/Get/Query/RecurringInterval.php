<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Prices\Get\Query;

enum RecurringInterval: string
{
    case Day = 'day';
    case Month = 'month';
    case Week = 'week';
    case Year = 'year';
}
