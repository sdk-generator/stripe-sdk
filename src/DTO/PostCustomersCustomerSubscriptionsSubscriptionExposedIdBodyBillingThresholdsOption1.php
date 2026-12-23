<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostCustomersCustomerSubscriptionsSubscriptionExposedIdBodyBillingThresholdsOption1 extends DTO
{
    public int $amount_gte;

    public bool $reset_billing_cycle_anchor;
}
