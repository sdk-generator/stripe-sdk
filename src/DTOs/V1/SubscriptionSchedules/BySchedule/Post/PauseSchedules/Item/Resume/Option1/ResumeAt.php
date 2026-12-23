<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\PauseSchedules\Item\Resume\Option1;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\PauseSchedules\Item\Resume\Option1\ResumeAt\Duration;
use \StripeSDK\Enums\Type121;

final class ResumeAt extends DTO
{
    public Duration $duration;

    public int $timestamp;

    #[Required]
    public Type121 $type;
}
