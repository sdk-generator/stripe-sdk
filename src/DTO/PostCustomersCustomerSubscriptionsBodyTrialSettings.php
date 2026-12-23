<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PostCustomersCustomerSubscriptionsBodyTrialSettings extends DTO
{
    #[Required]
    public PostCustomersCustomerSubscriptionsBodyTrialSettingsEndBehavior $end_behavior;
}
