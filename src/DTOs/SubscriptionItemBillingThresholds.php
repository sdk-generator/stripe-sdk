<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class SubscriptionItemBillingThresholds extends DTO
{
    public ?int $usage_gte;
}
