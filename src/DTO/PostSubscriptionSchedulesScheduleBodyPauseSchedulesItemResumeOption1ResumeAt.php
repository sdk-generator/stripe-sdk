<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type115;

final class PostSubscriptionSchedulesScheduleBodyPauseSchedulesItemResumeOption1ResumeAt extends DTO
{
    public PostSubscriptionSchedulesScheduleBodyPauseSchedulesItemResumeOption1ResumeAtDuration $duration;

    public int $timestamp;

    #[Required]
    public Type115 $type;
}
