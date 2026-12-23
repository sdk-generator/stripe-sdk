<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\ThresholdsResourceUsageThresholdConfigFilters;
use \StripeSDK\DTOs\Billing\Meter;

final class ThresholdsResourceUsageThresholdConfig extends DTO
{
    public ?ThresholdsResourceUsageThresholdConfigFilters $filters;

    #[Required]
    public int $gte;

    #[Required]
    public string|Meter $meter;

    #[Wire('recurrence')]
    public const string RECURRENCE = 'one_time';
}
