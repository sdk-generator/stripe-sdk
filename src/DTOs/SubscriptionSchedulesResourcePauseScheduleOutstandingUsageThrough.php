<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type71;

final class SubscriptionSchedulesResourcePauseScheduleOutstandingUsageThrough extends DTO
{
    #[Required]
    public Type71 $type;
}
