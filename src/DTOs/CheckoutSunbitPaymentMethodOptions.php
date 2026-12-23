<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    CheckoutSunbitPaymentMethodOptionsCaptureMethod, CheckoutSunbitPaymentMethodOptionsSetupFutureUsage
};

final class CheckoutSunbitPaymentMethodOptions extends DTO
{
    public CheckoutSunbitPaymentMethodOptionsCaptureMethod $capture_method;

    public CheckoutSunbitPaymentMethodOptionsSetupFutureUsage $setup_future_usage;
}
