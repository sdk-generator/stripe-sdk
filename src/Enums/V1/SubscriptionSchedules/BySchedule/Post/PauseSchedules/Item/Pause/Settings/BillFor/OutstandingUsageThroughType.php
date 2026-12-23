<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\SubscriptionSchedules\BySchedule\Post\PauseSchedules\Item\Pause\Settings\BillFor;

enum OutstandingUsageThroughType: string
{
    case None = 'none';
    case PauseAt = 'pause_at';
}
