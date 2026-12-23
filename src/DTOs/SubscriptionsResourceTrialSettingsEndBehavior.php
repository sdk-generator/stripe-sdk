<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{BillingCycleAnchor, MissingPaymentMethod};

final class SubscriptionsResourceTrialSettingsEndBehavior extends DTO
{
    public ?BillingCycleAnchor $billing_cycle_anchor;

    #[Required]
    public MissingPaymentMethod $missing_payment_method;
}
