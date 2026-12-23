<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\SubscriptionsResourceBillingSchedulesBillUntilDurationInterval;

final class SubscriptionsResourceBillingSchedulesBillUntilDuration extends DTO
{
    #[Required]
    public SubscriptionsResourceBillingSchedulesBillUntilDurationInterval $interval;

    public ?int $interval_count;
}
