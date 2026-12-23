<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\BillingPortal\Configurations\Post\Features\SubscriptionUpdate;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostBillingPortalConfigurationsBodyFeaturesSubscriptionUpdateScheduleAtPeriodEndConditions;

final class ScheduleAtPeriodEnd extends DTO
{
    public PostBillingPortalConfigurationsBodyFeaturesSubscriptionUpdateScheduleAtPeriodEndConditions $conditions;
}
