<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    SubscriptionsResourceTrialSettingsEndBehaviorBillingCycleAnchor,
    SubscriptionsResourceTrialSettingsEndBehaviorMissingPaymentMethod
};

final class SubscriptionsResourceTrialSettingsEndBehavior extends DTO
{
    public ?SubscriptionsResourceTrialSettingsEndBehaviorBillingCycleAnchor $billing_cycle_anchor;

    #[Required]
    public SubscriptionsResourceTrialSettingsEndBehaviorMissingPaymentMethod $missing_payment_method;
}
