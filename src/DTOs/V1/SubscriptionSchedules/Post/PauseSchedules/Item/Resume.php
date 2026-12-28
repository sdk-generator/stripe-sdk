<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SubscriptionSchedules\Post\PauseSchedules\Item;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\SubscriptionSchedules\Post\PauseSchedules\Item\Resume\{ResumeAt, Settings};

final class Resume extends DTO
{
    #[Required]
    public ResumeAt $resume_at;

    public Settings $settings;
}
