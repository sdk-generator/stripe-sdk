<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\SubscriptionSchedulesResourcePauseScheduleResumeStatusType;

final class SubscriptionSchedulesResourcePauseScheduleResumeStatus extends DTO
{
    public SubscriptionSchedulesResourcePauseScheduleStatusError $error;

    #[Required]
    public SubscriptionSchedulesResourcePauseScheduleResumeStatusType $type;
}
