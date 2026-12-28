<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\SubscriptionSchedulesResourcePauseScheduleOutstandingUsageThroughType;

final class SubscriptionSchedulesResourcePauseScheduleOutstandingUsageThrough extends DTO
{
    #[Required]
    public SubscriptionSchedulesResourcePauseScheduleOutstandingUsageThroughType $type;
}
