<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{PlanInterval, PlanUsageType};

final class Recurring extends DTO
{
    #[Required]
    public PlanInterval $interval;

    #[Required]
    public int $interval_count;

    #[Length(max: 5000), NullableField]
    public ?string $meter;

    #[Required]
    public PlanUsageType $usage_type;
}
