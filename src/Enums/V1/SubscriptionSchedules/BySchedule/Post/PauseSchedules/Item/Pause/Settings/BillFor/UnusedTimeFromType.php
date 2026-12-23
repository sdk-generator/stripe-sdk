<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\SubscriptionSchedules\BySchedule\Post\PauseSchedules\Item\Pause\Settings\BillFor;

enum UnusedTimeFromType: string
{
    case ItemCurrentPeriodStart = 'item_current_period_start';
    case None = 'none';
    case PauseAt = 'pause_at';
}
