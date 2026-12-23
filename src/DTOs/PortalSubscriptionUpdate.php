<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PortalSubscriptionUpdateDefaultAllowedUpdates, PortalSubscriptionUpdateProducts};
use \StripeSDK\Enums\{
    PortalSubscriptionUpdateBillingCycleAnchor, PortalSubscriptionUpdateProrationBehavior,
    PortalSubscriptionUpdateTrialUpdateBehavior
};

final class PortalSubscriptionUpdate extends DTO
{
    public ?PortalSubscriptionUpdateBillingCycleAnchor $billing_cycle_anchor;

    #[Required]
    public PortalSubscriptionUpdateDefaultAllowedUpdates $default_allowed_updates;

    #[Required]
    public bool $enabled;

    public ?PortalSubscriptionUpdateProducts $products;

    #[Required]
    public PortalSubscriptionUpdateProrationBehavior $proration_behavior;

    #[Required]
    public PortalResourceScheduleUpdateAtPeriodEnd $schedule_at_period_end;

    #[Required]
    public PortalSubscriptionUpdateTrialUpdateBehavior $trial_update_behavior;
}
