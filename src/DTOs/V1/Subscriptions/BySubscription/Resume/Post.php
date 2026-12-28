<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Subscriptions\BySubscription\Resume;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Subscriptions\BySubscription\Resume\Post\BillingCycleAnchor;
use \StripeSDK\Enums\{
    PortalSubscriptionCancelProrationBehavior, SubscriptionSchedulesResourcePauseScheduleResumeSettingsPaymentBehavior
};

final class Post extends DTO
{
    public BillingCycleAnchor $billing_cycle_anchor;

    public StringMap $expand;

    public SubscriptionSchedulesResourcePauseScheduleResumeSettingsPaymentBehavior $payment_behavior;

    public PortalSubscriptionCancelProrationBehavior $proration_behavior;

    public int $proration_date;
}
