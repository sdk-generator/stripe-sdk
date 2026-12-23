<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type71;

final class SubscriptionSchedulesResourcePauseScheduleResumeStatus extends DTO
{
    public SubscriptionSchedulesResourcePauseScheduleStatusError $error;

    #[Required]
    public Type71 $type;
}
