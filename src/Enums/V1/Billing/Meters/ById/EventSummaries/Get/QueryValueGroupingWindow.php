<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Billing\Meters\ById\EventSummaries\Get;

enum QueryValueGroupingWindow: string
{
    case Day = 'day';
    case Hour = 'hour';
}
