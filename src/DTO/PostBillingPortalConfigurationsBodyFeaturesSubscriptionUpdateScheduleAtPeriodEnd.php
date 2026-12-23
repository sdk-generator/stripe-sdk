<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostBillingPortalConfigurationsBodyFeaturesSubscriptionUpdateScheduleAtPeriodEndConditions;

final class PostBillingPortalConfigurationsBodyFeaturesSubscriptionUpdateScheduleAtPeriodEnd extends DTO
{
    public PostBillingPortalConfigurationsBodyFeaturesSubscriptionUpdateScheduleAtPeriodEndConditions $conditions;
}
