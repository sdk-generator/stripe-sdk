<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class SubscriptionSchedulesResourcePauseSchedule extends DTO
{
    #[Required, Length(max: 5000)]
    public string $key;

    #[Required]
    public SubscriptionSchedulesResourcePauseSchedulePause $pause;

    public ?SubscriptionSchedulesResourcePauseScheduleResume $resume;
}
