<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Billing\Alerts;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Billing\Alerts\Post\UsageThreshold;

final class Post extends DTO
{
    #[Wire('alert_type')]
    public const string ALERT_TYPE = 'usage_threshold';

    public StringMap $expand;

    #[Required, Length(max: 256)]
    public string $title;

    public UsageThreshold $usage_threshold;
}
