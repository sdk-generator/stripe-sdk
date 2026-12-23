<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\Post\SubscriptionData\TrialSettings;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\PaymentLinks\Post\SubscriptionData\TrialSettings\EndBehaviorMissingPaymentMethod;

final class EndBehavior extends DTO
{
    #[Required]
    public EndBehaviorMissingPaymentMethod $missing_payment_method;
}
