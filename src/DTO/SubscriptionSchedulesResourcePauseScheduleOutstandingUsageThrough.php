<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type69;

final class SubscriptionSchedulesResourcePauseScheduleOutstandingUsageThrough extends DTO
{
    #[Required]
    public Type69 $type;
}
