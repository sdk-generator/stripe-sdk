<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\Post\SubscriptionData;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\PaymentLinks\Post\SubscriptionData\TrialSettings\EndBehavior;

final class TrialSettings extends DTO
{
    #[Required]
    public EndBehavior $end_behavior;
}
