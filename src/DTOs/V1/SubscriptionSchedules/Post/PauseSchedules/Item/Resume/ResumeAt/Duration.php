<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SubscriptionSchedules\Post\PauseSchedules\Item\Resume\ResumeAt;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PlanInterval;

final class Duration extends DTO
{
    #[Required]
    public PlanInterval $interval;

    public int $interval_count;
}
