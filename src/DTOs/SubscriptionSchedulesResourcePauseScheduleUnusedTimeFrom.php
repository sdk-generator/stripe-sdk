<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type74;

final class SubscriptionSchedulesResourcePauseScheduleUnusedTimeFrom extends DTO
{
    #[Required]
    public Type74 $type;
}
