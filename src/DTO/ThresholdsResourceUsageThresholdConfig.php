<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\ThresholdsResourceUsageThresholdConfigFilters;

final class ThresholdsResourceUsageThresholdConfig extends DTO
{
    public ?ThresholdsResourceUsageThresholdConfigFilters $filters;

    #[Required]
    public int $gte;

    #[Required]
    public string|BillingMeter $meter;

    #[Wire('recurrence')]
    public const string RECURRENCE = 'one_time';
}
