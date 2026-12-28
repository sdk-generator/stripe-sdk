<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    PortalSubscriptionUpdateBillingCycleAnchor, SubscriptionsResourceTrialSettingsEndBehaviorMissingPaymentMethod
};

final class SubscriptionsResourceTrialSettingsEndBehavior extends DTO
{
    public ?PortalSubscriptionUpdateBillingCycleAnchor $billing_cycle_anchor;

    #[Required]
    public SubscriptionsResourceTrialSettingsEndBehaviorMissingPaymentMethod $missing_payment_method;
}
