<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    PaymentFlowsPrivatePaymentMethodsNaverPayPaymentMethodOptionsCaptureMethod,
    PaymentFlowsPrivatePaymentMethodsNaverPayPaymentMethodOptionsSetupFutureUsage
};

final class PaymentFlowsPrivatePaymentMethodsNaverPayPaymentMethodOptions extends DTO
{
    public PaymentFlowsPrivatePaymentMethodsNaverPayPaymentMethodOptionsCaptureMethod $capture_method;

    public PaymentFlowsPrivatePaymentMethodsNaverPayPaymentMethodOptionsSetupFutureUsage $setup_future_usage;
}
