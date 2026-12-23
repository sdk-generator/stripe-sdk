<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Subscriptions\Post\PendingInvoiceItemInterval;

enum Option1Interval: string
{
    case Day = 'day';
    case Month = 'month';
    case Week = 'week';
    case Year = 'year';
}
