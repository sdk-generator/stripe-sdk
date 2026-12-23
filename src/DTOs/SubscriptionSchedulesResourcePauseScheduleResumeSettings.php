<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{BillingCycleAnchor3, PaymentBehavior, ProrationBehavior};

final class SubscriptionSchedulesResourcePauseScheduleResumeSettings extends DTO
{
    #[Required]
    public BillingCycleAnchor3 $billing_cycle_anchor;

    #[Required]
    public PaymentBehavior $payment_behavior;

    #[Required]
    public ProrationBehavior $proration_behavior;
}
