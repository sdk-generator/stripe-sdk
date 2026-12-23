<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Interval5;

final class PostSubscriptionSchedulesScheduleBodyPauseSchedulesItemResumeOption1ResumeAtDuration extends DTO
{
    #[Required]
    public Interval5 $interval;

    public int $interval_count;
}
