<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\MissingPaymentMethod;

final class PostCheckoutSessionsBodySubscriptionDataTrialSettingsEndBehavior extends DTO
{
    #[Required]
    public MissingPaymentMethod $missing_payment_method;
}
