<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\SubscriptionsResourceBillingSchedulesBillUntilType;

final class SubscriptionsResourceBillingSchedulesBillUntil extends DTO
{
    #[Required]
    public int $computed_timestamp;

    public ?SubscriptionsResourceBillingSchedulesBillUntilDuration $duration;

    public ?int $timestamp;

    #[Required]
    public SubscriptionsResourceBillingSchedulesBillUntilType $type;
}
