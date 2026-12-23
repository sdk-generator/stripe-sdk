<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\TrialSettings;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\TrialSettings\{
    EndBehaviorBillingCycleAnchor, EndBehaviorMissingPaymentMethod
};

final class EndBehavior extends DTO
{
    public EndBehaviorBillingCycleAnchor $billing_cycle_anchor;

    public EndBehaviorMissingPaymentMethod $missing_payment_method;
}
