<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Subscriptions\BySubscription\Resume;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Subscriptions\BySubscription\Resume\Post\BillingCycleAnchor;
use \StripeSDK\Enums\V1\Subscriptions\BySubscription\Resume\{PostPaymentBehavior, PostProrationBehavior};

final class Post extends DTO
{
    public BillingCycleAnchor $billing_cycle_anchor;

    public StringMap $expand;

    public PostPaymentBehavior $payment_behavior;

    public PostProrationBehavior $proration_behavior;

    public int $proration_date;
}
