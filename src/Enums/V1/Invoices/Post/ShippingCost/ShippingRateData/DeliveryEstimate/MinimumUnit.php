<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Invoices\Post\ShippingCost\ShippingRateData\DeliveryEstimate;

enum MinimumUnit: string
{
    case BusinessDay = 'business_day';
    case Day = 'day';
    case Hour = 'hour';
    case Month = 'month';
    case Week = 'week';
}
