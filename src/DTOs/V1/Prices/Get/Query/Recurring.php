<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Prices\Get\Query;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{PlanInterval, PlanUsageType};

final class Recurring extends DTO
{
    public PlanInterval $interval;

    #[Length(max: 5000)]
    public string $meter;

    public PlanUsageType $usage_type;
}
