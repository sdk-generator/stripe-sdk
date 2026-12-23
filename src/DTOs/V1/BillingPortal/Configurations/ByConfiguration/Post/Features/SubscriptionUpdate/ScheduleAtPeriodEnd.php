<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\BillingPortal\Configurations\ByConfiguration\Post\Features\SubscriptionUpdate;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostBillingPortalConfigurationsConfigurationBodyFeaturesSubscriptionUpdateScheduleAtPeriodEndConditions;

final class ScheduleAtPeriodEnd extends DTO
{
    public PostBillingPortalConfigurationsConfigurationBodyFeaturesSubscriptionUpdateScheduleAtPeriodEndConditions|string $conditions;
}
