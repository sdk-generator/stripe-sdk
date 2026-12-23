<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostBillingPortalConfigurationsBodyFeaturesSubscriptionUpdateDefaultAllowedUpdates,
    PostBillingPortalConfigurationsBodyFeaturesSubscriptionUpdateProducts
};
use \StripeSDK\Enums\{BillingCycleAnchor, ProrationBehavior, TrialUpdateBehavior};

final class PostBillingPortalConfigurationsBodyFeaturesSubscriptionUpdate extends DTO
{
    public BillingCycleAnchor $billing_cycle_anchor;

    public PostBillingPortalConfigurationsBodyFeaturesSubscriptionUpdateDefaultAllowedUpdates|string $default_allowed_updates;

    #[Required]
    public bool $enabled;

    public PostBillingPortalConfigurationsBodyFeaturesSubscriptionUpdateProducts|string $products;

    public ProrationBehavior $proration_behavior;

    public PostBillingPortalConfigurationsBodyFeaturesSubscriptionUpdateScheduleAtPeriodEnd $schedule_at_period_end;

    public TrialUpdateBehavior $trial_update_behavior;
}
