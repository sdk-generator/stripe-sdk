<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PortalSubscriptionUpdateProductArray;
use \StripeSDK\Collections\PortalSubscriptionUpdate\DefaultAllowedUpdates;
use \StripeSDK\Enums\{
    PortalSubscriptionCancelProrationBehavior, PortalSubscriptionUpdateBillingCycleAnchor,
    PortalSubscriptionUpdateTrialUpdateBehavior
};

final class PortalSubscriptionUpdate extends DTO
{
    public ?PortalSubscriptionUpdateBillingCycleAnchor $billing_cycle_anchor;

    #[Required]
    public DefaultAllowedUpdates $default_allowed_updates;

    #[Required]
    public bool $enabled;

    public ?PortalSubscriptionUpdateProductArray $products;

    #[Required]
    public PortalSubscriptionCancelProrationBehavior $proration_behavior;

    #[Required]
    public PortalResourceScheduleUpdateAtPeriodEnd $schedule_at_period_end;

    #[Required]
    public PortalSubscriptionUpdateTrialUpdateBehavior $trial_update_behavior;
}
