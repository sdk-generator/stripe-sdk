<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    PaymentFlowsPrivatePaymentMethodsKakaoPayPaymentMethodOptionsCaptureMethod,
    PaymentFlowsPrivatePaymentMethodsKakaoPayPaymentMethodOptionsSetupFutureUsage
};

final class PaymentFlowsPrivatePaymentMethodsKakaoPayPaymentMethodOptions extends DTO
{
    public PaymentFlowsPrivatePaymentMethodsKakaoPayPaymentMethodOptionsCaptureMethod $capture_method;

    public PaymentFlowsPrivatePaymentMethodsKakaoPayPaymentMethodOptionsSetupFutureUsage $setup_future_usage;
}
