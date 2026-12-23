<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\PauseSchedules\Item\Resume;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\PauseSchedules\Item\Resume\Option1\{ResumeAt, Settings};

final class Option1 extends DTO
{
    public ResumeAt $resume_at;

    public Settings $settings;
}
