<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Prices\Post;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{Interval5, UsageType};

final class Recurring extends DTO
{
    #[Required]
    public Interval5 $interval;

    public int $interval_count;

    #[Length(max: 5000)]
    public string $meter;

    public UsageType $usage_type;
}
