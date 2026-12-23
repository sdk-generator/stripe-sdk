<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostBillingAlertsBody extends DTO
{
    #[Wire('alert_type')]
    public const string ALERT_TYPE = 'usage_threshold';

    public StringMap $expand;

    #[Required, Length(max: 256)]
    public string $title;

    public PostBillingAlertsBodyUsageThreshold $usage_threshold;
}
