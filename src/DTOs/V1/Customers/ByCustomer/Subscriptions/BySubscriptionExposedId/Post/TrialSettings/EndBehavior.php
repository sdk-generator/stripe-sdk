<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\TrialSettings;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{BillingCycleAnchor, MissingPaymentMethod};

final class EndBehavior extends DTO
{
    public BillingCycleAnchor $billing_cycle_anchor;

    public MissingPaymentMethod $missing_payment_method;
}
