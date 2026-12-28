<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SubscriptionSchedulesResourcePauseScheduleResume extends DTO
{
    #[Required]
    public int $resume_at;

    #[Required]
    public SubscriptionSchedulesResourcePauseScheduleResumeSettings $settings;

    #[Required]
    public SubscriptionSchedulesResourcePauseScheduleResumeStatus $status;
}
