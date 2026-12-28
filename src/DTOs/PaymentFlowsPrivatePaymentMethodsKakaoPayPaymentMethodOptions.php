<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    CheckoutAffirmPaymentMethodOptionsCaptureMethod, CheckoutAmazonPayPaymentMethodOptionsSetupFutureUsage
};

final class PaymentFlowsPrivatePaymentMethodsKakaoPayPaymentMethodOptions extends DTO
{
    public CheckoutAffirmPaymentMethodOptionsCaptureMethod $capture_method;

    public CheckoutAmazonPayPaymentMethodOptionsSetupFutureUsage $setup_future_usage;
}
