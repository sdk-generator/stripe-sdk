<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PostPaymentLinksPaymentLinkBodySubscriptionDataTrialSettingsOption1 extends DTO
{
    #[Required]
    public PostPaymentLinksPaymentLinkBodySubscriptionDataTrialSettingsOption1EndBehavior $end_behavior;
}
