<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{Interval5, UsageType};

final class Recurring extends DTO
{
    #[Required]
    public Interval5 $interval;

    #[Required]
    public int $interval_count;

    #[Length(max: 5000), NullableField]
    public ?string $meter;

    #[Required]
    public UsageType $usage_type;
}
