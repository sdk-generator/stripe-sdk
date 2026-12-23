<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PostSubscriptionSchedulesBodyPauseSchedulesItemResume extends DTO
{
    #[Required]
    public PostSubscriptionSchedulesBodyPauseSchedulesItemResumeResumeAt $resume_at;

    public PostSubscriptionSchedulesBodyPauseSchedulesItemResumeSettings $settings;
}
