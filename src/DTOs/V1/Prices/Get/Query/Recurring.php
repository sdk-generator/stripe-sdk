<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Prices\Get\Query;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Prices\Get\Query\{RecurringInterval, RecurringUsageType};

final class Recurring extends DTO
{
    public RecurringInterval $interval;

    #[Length(max: 5000)]
    public string $meter;

    public RecurringUsageType $usage_type;
}
