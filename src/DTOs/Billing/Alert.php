<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\Billing;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\ThresholdsResourceUsageThresholdConfig;
use \StripeSDK\Enums\Billing\AlertStatus;

final class Alert extends DTO
{
    #[Wire('alert_type')]
    public const string ALERT_TYPE = 'usage_threshold';

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public bool $livemode;

    #[Wire('object')]
    public const string OBJECT = 'billing.alert';

    public ?AlertStatus $status;

    #[Required, Length(max: 5000)]
    public string $title;

    public ?ThresholdsResourceUsageThresholdConfig $usage_threshold;
}
