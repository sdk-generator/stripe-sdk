<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\Phases\Item;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\SubscriptionSchedules\BySchedule\Post\Phases\Item\DurationInterval;

final class Duration extends DTO
{
    #[Required]
    public DurationInterval $interval;

    public int $interval_count;
}
