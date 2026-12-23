<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    CheckoutSamsungPayPaymentMethodOptionsCaptureMethod, CheckoutSamsungPayPaymentMethodOptionsSetupFutureUsage
};

final class CheckoutSamsungPayPaymentMethodOptions extends DTO
{
    public CheckoutSamsungPayPaymentMethodOptionsCaptureMethod $capture_method;

    public CheckoutSamsungPayPaymentMethodOptionsSetupFutureUsage $setup_future_usage;
}
