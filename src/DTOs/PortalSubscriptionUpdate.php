<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PortalSubscriptionUpdateDefaultAllowedUpdates, PortalSubscriptionUpdateProducts};
use \StripeSDK\Enums\{BillingCycleAnchor, ProrationBehavior, TrialUpdateBehavior};

final class PortalSubscriptionUpdate extends DTO
{
    public ?BillingCycleAnchor $billing_cycle_anchor;

    #[Required]
    public PortalSubscriptionUpdateDefaultAllowedUpdates $default_allowed_updates;

    #[Required]
    public bool $enabled;

    public ?PortalSubscriptionUpdateProducts $products;

    #[Required]
    public ProrationBehavior $proration_behavior;

    #[Required]
    public PortalResourceScheduleUpdateAtPeriodEnd $schedule_at_period_end;

    #[Required]
    public TrialUpdateBehavior $trial_update_behavior;
}
