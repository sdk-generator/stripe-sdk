<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\SubscriptionData\TrialSettings\Option1;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\MissingPaymentMethod;

final class EndBehavior extends DTO
{
    #[Required]
    public MissingPaymentMethod $missing_payment_method;
}
