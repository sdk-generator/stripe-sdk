<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Subscriptions\BySubscriptionExposedId\Post\Items\Item\BillingThresholds;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Option1 extends DTO
{
    #[Required]
    public int $usage_gte;
}
