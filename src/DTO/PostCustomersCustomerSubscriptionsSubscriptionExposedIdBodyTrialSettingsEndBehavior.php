<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{BillingCycleAnchor, MissingPaymentMethod};

final class PostCustomersCustomerSubscriptionsSubscriptionExposedIdBodyTrialSettingsEndBehavior extends DTO
{
    public BillingCycleAnchor $billing_cycle_anchor;

    public MissingPaymentMethod $missing_payment_method;
}
