<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PlanInterval;

final class SubscriptionsResourceBillingSchedulesBillUntilDuration extends DTO
{
    #[Required]
    public PlanInterval $interval;

    public ?int $interval_count;
}
