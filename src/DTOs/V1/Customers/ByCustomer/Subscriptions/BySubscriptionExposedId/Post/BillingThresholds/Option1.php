<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\BillingThresholds;

use \SDKRuntime\Models\DTO;

final class Option1 extends DTO
{
    public int $amount_gte;

    public bool $reset_billing_cycle_anchor;
}
