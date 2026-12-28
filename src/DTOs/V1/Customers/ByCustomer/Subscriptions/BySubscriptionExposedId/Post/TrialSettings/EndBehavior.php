<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\TrialSettings;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    PortalSubscriptionUpdateBillingCycleAnchor, SubscriptionsResourceTrialSettingsEndBehaviorMissingPaymentMethod
};

final class EndBehavior extends DTO
{
    public PortalSubscriptionUpdateBillingCycleAnchor $billing_cycle_anchor;

    public SubscriptionsResourceTrialSettingsEndBehaviorMissingPaymentMethod $missing_payment_method;
}
