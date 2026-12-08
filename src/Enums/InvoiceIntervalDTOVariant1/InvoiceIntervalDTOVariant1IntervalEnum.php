<?php

declare(strict_types=1);

namespace StripeSDK\Enums\InvoiceIntervalDTOVariant1;

enum InvoiceIntervalDTOVariant1IntervalEnum: string
{
    case Day = 'day';
    case Month = 'month';
    case Week = 'week';
    case Year = 'year';
}
