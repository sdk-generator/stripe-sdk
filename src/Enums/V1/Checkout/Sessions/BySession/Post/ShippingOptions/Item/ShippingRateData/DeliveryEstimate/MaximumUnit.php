<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Checkout\Sessions\BySession\Post\ShippingOptions\Item\ShippingRateData\DeliveryEstimate;

enum MaximumUnit: string
{
    case BusinessDay = 'business_day';
    case Day = 'day';
    case Hour = 'hour';
    case Month = 'month';
    case Week = 'week';
}
