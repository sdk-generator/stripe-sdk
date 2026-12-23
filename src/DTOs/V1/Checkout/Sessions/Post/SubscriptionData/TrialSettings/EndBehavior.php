<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\SubscriptionData\TrialSettings;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\MissingPaymentMethod;

final class EndBehavior extends DTO
{
    #[Required]
    public MissingPaymentMethod $missing_payment_method;
}
