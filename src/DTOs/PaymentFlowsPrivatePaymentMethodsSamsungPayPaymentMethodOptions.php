<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    PaymentFlowsPrivatePaymentMethodsSamsungPayPaymentMethodOptionsCaptureMethod,
    PaymentFlowsPrivatePaymentMethodsSamsungPayPaymentMethodOptionsSetupFutureUsage
};

final class PaymentFlowsPrivatePaymentMethodsSamsungPayPaymentMethodOptions extends DTO
{
    public PaymentFlowsPrivatePaymentMethodsSamsungPayPaymentMethodOptionsCaptureMethod $capture_method;

    public PaymentFlowsPrivatePaymentMethodsSamsungPayPaymentMethodOptionsSetupFutureUsage $setup_future_usage;
}
