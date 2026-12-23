<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\SubscriptionSchedulesResourcePauseSchedulePauseStatusType;

final class SubscriptionSchedulesResourcePauseSchedulePauseStatus extends DTO
{
    public SubscriptionSchedulesResourcePauseScheduleStatusError $error;

    #[Required]
    public SubscriptionSchedulesResourcePauseSchedulePauseStatusType $type;
}
