<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PostBillingPortalSessionsBodyFlowDataSubscriptionCancel extends DTO
{
    public PostBillingPortalSessionsBodyFlowDataSubscriptionCancelRetention $retention;

    #[Required, Length(max: 5000)]
    public string $subscription;
}
