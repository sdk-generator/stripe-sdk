<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    PaymentFlowsPrivatePaymentMethodsPaycoPaymentMethodOptionsCaptureMethod,
    PaymentFlowsPrivatePaymentMethodsPaycoPaymentMethodOptionsSetupFutureUsage
};

final class PaymentFlowsPrivatePaymentMethodsPaycoPaymentMethodOptions extends DTO
{
    public PaymentFlowsPrivatePaymentMethodsPaycoPaymentMethodOptionsCaptureMethod $capture_method;

    public PaymentFlowsPrivatePaymentMethodsPaycoPaymentMethodOptionsSetupFutureUsage $setup_future_usage;
}
