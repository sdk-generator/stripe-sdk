<?php

declare(strict_types=1);

namespace StripeSDK\Enums\InvoiceIntervalDTO2Variant1;

enum InvoiceIntervalDTO2Variant1IntervalEnum: string
{
    case Day = 'day';
    case Month = 'month';
    case Week = 'week';
    case Year = 'year';
}
