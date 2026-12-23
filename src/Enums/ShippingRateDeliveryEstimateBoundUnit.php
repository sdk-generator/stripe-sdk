<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum ShippingRateDeliveryEstimateBoundUnit: string
{
    case BusinessDay = 'business_day';
    case Day = 'day';
    case Hour = 'hour';
    case Month = 'month';
    case Week = 'week';
}
