<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SubscriptionSchedulesResourcePauseScheduleBillFor extends DTO
{
    #[Required]
    public SubscriptionSchedulesResourcePauseScheduleOutstandingUsageThrough $outstanding_usage_through;

    #[Required]
    public SubscriptionSchedulesResourcePauseScheduleUnusedTimeFrom $unused_time_from;
}
