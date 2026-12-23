<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PostCustomersCustomerSubscriptionsSubscriptionExposedIdBodyTrialSettings extends DTO
{
    #[Required]
    public PostCustomersCustomerSubscriptionsSubscriptionExposedIdBodyTrialSettingsEndBehavior $end_behavior;
}
