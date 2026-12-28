<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\SubscriptionSchedulesResourcePauseScheduleUnusedTimeFromType;

final class SubscriptionSchedulesResourcePauseScheduleUnusedTimeFrom extends DTO
{
    #[Required]
    public SubscriptionSchedulesResourcePauseScheduleUnusedTimeFromType $type;
}
