<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    CheckoutKakaoPayPaymentMethodOptionsCaptureMethod, CheckoutKakaoPayPaymentMethodOptionsSetupFutureUsage
};

final class CheckoutKakaoPayPaymentMethodOptions extends DTO
{
    public CheckoutKakaoPayPaymentMethodOptionsCaptureMethod $capture_method;

    public CheckoutKakaoPayPaymentMethodOptionsSetupFutureUsage $setup_future_usage;
}
