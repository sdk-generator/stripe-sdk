<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\SubscriptionData\TrialSettings\Option1;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\PaymentLinks\ByPaymentLink\Post\SubscriptionData\TrialSettings\Option1\EndBehaviorMissingPaymentMethod;

final class EndBehavior extends DTO
{
    #[Required]
    public EndBehaviorMissingPaymentMethod $missing_payment_method;
}
