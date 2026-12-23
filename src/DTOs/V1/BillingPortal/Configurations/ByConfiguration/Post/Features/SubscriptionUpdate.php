<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\BillingPortal\Configurations\ByConfiguration\Post\Features;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostBillingPortalConfigurationsConfigurationBodyFeaturesSubscriptionUpdateDefaultAllowedUpdates,
    PostBillingPortalConfigurationsConfigurationBodyFeaturesSubscriptionUpdateProducts
};
use \StripeSDK\DTOs\V1\BillingPortal\Configurations\ByConfiguration\Post\Features\SubscriptionUpdate\ScheduleAtPeriodEnd;
use \StripeSDK\Enums\{BillingCycleAnchor, ProrationBehavior, TrialUpdateBehavior};

final class SubscriptionUpdate extends DTO
{
    public BillingCycleAnchor $billing_cycle_anchor;

    public PostBillingPortalConfigurationsConfigurationBodyFeaturesSubscriptionUpdateDefaultAllowedUpdates|string $default_allowed_updates;

    public bool $enabled;

    public PostBillingPortalConfigurationsConfigurationBodyFeaturesSubscriptionUpdateProducts|string $products;

    public ProrationBehavior $proration_behavior;

    public ScheduleAtPeriodEnd $schedule_at_period_end;

    public TrialUpdateBehavior $trial_update_behavior;
}
