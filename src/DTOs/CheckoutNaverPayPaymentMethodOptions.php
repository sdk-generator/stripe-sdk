<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    CheckoutNaverPayPaymentMethodOptionsCaptureMethod, CheckoutNaverPayPaymentMethodOptionsSetupFutureUsage
};

final class CheckoutNaverPayPaymentMethodOptions extends DTO
{
    public CheckoutNaverPayPaymentMethodOptionsCaptureMethod $capture_method;

    public CheckoutNaverPayPaymentMethodOptionsSetupFutureUsage $setup_future_usage;
}
