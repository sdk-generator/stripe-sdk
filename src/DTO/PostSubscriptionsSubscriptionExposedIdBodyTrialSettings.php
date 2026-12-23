<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PostSubscriptionsSubscriptionExposedIdBodyTrialSettings extends DTO
{
    #[Required]
    public PostSubscriptionsSubscriptionExposedIdBodyTrialSettingsEndBehavior $end_behavior;
}
