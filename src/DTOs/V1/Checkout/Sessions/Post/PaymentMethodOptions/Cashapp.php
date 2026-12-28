<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    CheckoutAcssDebitPaymentMethodOptionsSetupFutureUsage, CheckoutAffirmPaymentMethodOptionsCaptureMethod
};

final class Cashapp extends DTO
{
    public CheckoutAffirmPaymentMethodOptionsCaptureMethod $capture_method;

    public CheckoutAcssDebitPaymentMethodOptionsSetupFutureUsage $setup_future_usage;
}
