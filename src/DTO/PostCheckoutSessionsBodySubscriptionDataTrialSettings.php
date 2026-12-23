<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PostCheckoutSessionsBodySubscriptionDataTrialSettings extends DTO
{
    #[Required]
    public PostCheckoutSessionsBodySubscriptionDataTrialSettingsEndBehavior $end_behavior;
}
