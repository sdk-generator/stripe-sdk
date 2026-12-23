<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\BillingPortal\Configurations\Post\Features;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostBillingPortalConfigurationsBodyFeaturesSubscriptionUpdateDefaultAllowedUpdates,
    PostBillingPortalConfigurationsBodyFeaturesSubscriptionUpdateProducts
};
use \StripeSDK\DTOs\V1\BillingPortal\Configurations\Post\Features\SubscriptionUpdate\ScheduleAtPeriodEnd;
use \StripeSDK\Enums\V1\BillingPortal\Configurations\Post\Features\{
    SubscriptionUpdateBillingCycleAnchor, SubscriptionUpdateProrationBehavior, SubscriptionUpdateTrialUpdateBehavior
};

final class SubscriptionUpdate extends DTO
{
    public SubscriptionUpdateBillingCycleAnchor $billing_cycle_anchor;

    public PostBillingPortalConfigurationsBodyFeaturesSubscriptionUpdateDefaultAllowedUpdates|string $default_allowed_updates;

    #[Required]
    public bool $enabled;

    public PostBillingPortalConfigurationsBodyFeaturesSubscriptionUpdateProducts|string $products;

    public SubscriptionUpdateProrationBehavior $proration_behavior;

    public ScheduleAtPeriodEnd $schedule_at_period_end;

    public SubscriptionUpdateTrialUpdateBehavior $trial_update_behavior;
}
