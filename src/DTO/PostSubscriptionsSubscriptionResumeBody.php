<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\{PaymentBehavior, ProrationBehavior};

final class PostSubscriptionsSubscriptionResumeBody extends DTO
{
    public PostSubscriptionsSubscriptionResumeBodyBillingCycleAnchor $billing_cycle_anchor;

    public StringMap $expand;

    public PaymentBehavior $payment_behavior;

    public ProrationBehavior $proration_behavior;

    public int $proration_date;
}
