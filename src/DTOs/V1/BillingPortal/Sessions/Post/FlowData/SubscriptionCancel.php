<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\BillingPortal\Sessions\Post\FlowData;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\BillingPortal\Sessions\Post\FlowData\SubscriptionCancel\Retention;

final class SubscriptionCancel extends DTO
{
    public Retention $retention;

    #[Required, Length(max: 5000)]
    public string $subscription;
}
