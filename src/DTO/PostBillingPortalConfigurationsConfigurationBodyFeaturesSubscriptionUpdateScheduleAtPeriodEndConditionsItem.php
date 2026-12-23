<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type59;

final class PostBillingPortalConfigurationsConfigurationBodyFeaturesSubscriptionUpdateScheduleAtPeriodEndConditionsItem extends DTO
{
    #[Required]
    public Type59 $type;
}
