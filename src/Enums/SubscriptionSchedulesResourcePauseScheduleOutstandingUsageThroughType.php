<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum SubscriptionSchedulesResourcePauseScheduleOutstandingUsageThroughType: string
{
    case None = 'none';
    case PauseAt = 'pause_at';
}
