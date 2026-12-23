<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type72;

final class SubscriptionSchedulesResourcePauseScheduleUnusedTimeFrom extends DTO
{
    #[Required]
    public Type72 $type;
}
