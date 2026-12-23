<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\PauseSchedules\Item\Resume\Option1;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{BillingCycleAnchor3, PaymentBehavior, ProrationBehavior};

final class Settings extends DTO
{
    public BillingCycleAnchor3 $billing_cycle_anchor;

    public PaymentBehavior $payment_behavior;

    public ProrationBehavior $proration_behavior;
}
