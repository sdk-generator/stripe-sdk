<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SubscriptionSchedulesResourcePauseSchedulePause extends DTO
{
    #[Required]
    public int $pause_at;

    public ?SubscriptionSchedulesResourcePauseSchedulePauseSettings $settings;

    #[Required]
    public SubscriptionSchedulesResourcePauseSchedulePauseStatus $status;
}
