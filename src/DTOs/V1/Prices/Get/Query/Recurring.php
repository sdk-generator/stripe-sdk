<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Prices\Get\Query;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{Interval5, UsageType};

final class Recurring extends DTO
{
    public Interval5 $interval;

    #[Length(max: 5000)]
    public string $meter;

    public UsageType $usage_type;
}
