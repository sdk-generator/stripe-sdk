<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class SubscriptionBillingThresholds extends DTO
{
    public ?int $amount_gte;

    public ?bool $reset_billing_cycle_anchor;
}
