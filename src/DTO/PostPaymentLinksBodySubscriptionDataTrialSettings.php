<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PostPaymentLinksBodySubscriptionDataTrialSettings extends DTO
{
    #[Required]
    public PostPaymentLinksBodySubscriptionDataTrialSettingsEndBehavior $end_behavior;
}
