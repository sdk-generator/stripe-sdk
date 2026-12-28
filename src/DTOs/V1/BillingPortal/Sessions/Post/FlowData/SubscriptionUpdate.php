<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\BillingPortal\Sessions\Post\FlowData;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class SubscriptionUpdate extends DTO
{
    #[Required, Length(max: 5000)]
    public string $subscription;
}
