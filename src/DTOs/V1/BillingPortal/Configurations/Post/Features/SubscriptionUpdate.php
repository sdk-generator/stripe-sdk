<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\BillingPortal\Configurations\Post\Features;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\V1\BillingPortal\Configurations\Post\Features\SubscriptionUpdate\{
    DefaultAllowedUpdates, Products
};
use \StripeSDK\DTOs\V1\BillingPortal\Configurations\Post\Features\SubscriptionUpdate\ScheduleAtPeriodEnd;
use \StripeSDK\Enums\{
    PortalSubscriptionCancelProrationBehavior, PortalSubscriptionUpdateBillingCycleAnchor,
    PortalSubscriptionUpdateTrialUpdateBehavior
};

final class SubscriptionUpdate extends DTO
{
    public PortalSubscriptionUpdateBillingCycleAnchor $billing_cycle_anchor;

    public DefaultAllowedUpdates|string $default_allowed_updates;

    #[Required]
    public bool $enabled;

    public Products|string $products;

    public PortalSubscriptionCancelProrationBehavior $proration_behavior;

    public ScheduleAtPeriodEnd $schedule_at_period_end;

    public PortalSubscriptionUpdateTrialUpdateBehavior $trial_update_behavior;
}
