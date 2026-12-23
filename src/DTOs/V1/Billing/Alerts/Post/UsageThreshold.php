<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Billing\Alerts\Post;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostBillingAlertsBodyUsageThresholdFilters;

final class UsageThreshold extends DTO
{
    public PostBillingAlertsBodyUsageThresholdFilters $filters;

    #[Required]
    public int $gte;

    #[Required, Length(max: 5000)]
    public string $meter;

    #[Wire('recurrence')]
    public const string RECURRENCE = 'one_time';
}
