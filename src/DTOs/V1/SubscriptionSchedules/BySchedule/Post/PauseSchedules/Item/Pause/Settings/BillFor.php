<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\PauseSchedules\Item\Pause\Settings;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\PauseSchedules\Item\Pause\Settings\BillFor\{
    OutstandingUsageThrough, UnusedTimeFrom
};

final class BillFor extends DTO
{
    public OutstandingUsageThrough $outstanding_usage_through;

    public UnusedTimeFrom $unused_time_from;
}
