<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type70;

final class SubscriptionSchedulesResourcePauseSchedulePauseStatus extends DTO
{
    public SubscriptionSchedulesResourcePauseScheduleStatusError $error;

    #[Required]
    public Type70 $type;
}
