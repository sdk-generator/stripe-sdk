<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\PauseSchedules\Item\Pause;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\SubscriptionSchedules\BySchedule\Post\PauseSchedules\Item\Pause\PauseAtType;

final class PauseAt extends DTO
{
    public int $timestamp;

    #[Required]
    public PauseAtType $type;
}
