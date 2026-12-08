<?php

declare(strict_types=1);

namespace StripeSDK\Enums\KlarnaSubscriptionsDTOVariant1Item;

enum KlarnaSubscriptionsDTOVariant1ItemIntervalEnum: string
{
    case Day = 'day';
    case Month = 'month';
    case Week = 'week';
    case Year = 'year';
}
