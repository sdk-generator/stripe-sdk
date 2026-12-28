<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    CheckoutAffirmPaymentMethodOptionsCaptureMethod, CheckoutAffirmPaymentMethodOptionsSetupFutureUsage
};

final class AfterpayClearpay extends DTO
{
    public CheckoutAffirmPaymentMethodOptionsCaptureMethod $capture_method;

    public CheckoutAffirmPaymentMethodOptionsSetupFutureUsage $setup_future_usage;
}
