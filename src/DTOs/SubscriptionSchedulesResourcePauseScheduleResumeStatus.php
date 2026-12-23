<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type73;

final class SubscriptionSchedulesResourcePauseScheduleResumeStatus extends DTO
{
    public SubscriptionSchedulesResourcePauseScheduleStatusError $error;

    #[Required]
    public Type73 $type;
}
