<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{BillingCycleAnchor3, PaymentBehavior, ProrationBehavior};

final class PostSubscriptionSchedulesScheduleBodyPauseSchedulesItemResumeOption1Settings extends DTO
{
    public BillingCycleAnchor3 $billing_cycle_anchor;

    public PaymentBehavior $payment_behavior;

    public ProrationBehavior $proration_behavior;
}
