<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Prices\Post;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{PlanInterval, PlanUsageType};

final class Recurring extends DTO
{
    #[Required]
    public PlanInterval $interval;

    public int $interval_count;

    #[Length(max: 5000)]
    public string $meter;

    public PlanUsageType $usage_type;
}
