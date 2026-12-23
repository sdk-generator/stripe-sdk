<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\SubscriptionsResourceBillingSchedulesAppliesTo;

final class SubscriptionsResourceBillingSchedules extends DTO
{
    public ?SubscriptionsResourceBillingSchedulesAppliesTo $applies_to;

    #[Required]
    public SubscriptionsResourceBillingSchedulesBillUntil $bill_until;

    #[Required, Length(max: 5000)]
    public string $key;
}
