<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\BillingPortal\Configurations\ByConfiguration\Post\Features;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostBillingPortalConfigurationsConfigurationBodyFeaturesSubscriptionUpdateDefaultAllowedUpdates,
    PostBillingPortalConfigurationsConfigurationBodyFeaturesSubscriptionUpdateProducts
};
use \StripeSDK\DTOs\V1\BillingPortal\Configurations\ByConfiguration\Post\Features\SubscriptionUpdate\ScheduleAtPeriodEnd;
use \StripeSDK\Enums\V1\BillingPortal\Configurations\ByConfiguration\Post\Features\{
    SubscriptionUpdateBillingCycleAnchor, SubscriptionUpdateProrationBehavior, SubscriptionUpdateTrialUpdateBehavior
};

final class SubscriptionUpdate extends DTO
{
    public SubscriptionUpdateBillingCycleAnchor $billing_cycle_anchor;

    public PostBillingPortalConfigurationsConfigurationBodyFeaturesSubscriptionUpdateDefaultAllowedUpdates|string $default_allowed_updates;

    public bool $enabled;

    public PostBillingPortalConfigurationsConfigurationBodyFeaturesSubscriptionUpdateProducts|string $products;

    public SubscriptionUpdateProrationBehavior $proration_behavior;

    public ScheduleAtPeriodEnd $schedule_at_period_end;

    public SubscriptionUpdateTrialUpdateBehavior $trial_update_behavior;
}
