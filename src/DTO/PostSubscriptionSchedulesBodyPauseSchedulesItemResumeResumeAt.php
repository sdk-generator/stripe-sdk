<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type121;

final class PostSubscriptionSchedulesBodyPauseSchedulesItemResumeResumeAt extends DTO
{
    public PostSubscriptionSchedulesBodyPauseSchedulesItemResumeResumeAtDuration $duration;

    public int $timestamp;

    #[Required]
    public Type121 $type;
}
