<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    CheckoutPaycoPaymentMethodOptionsCaptureMethod, CheckoutPaycoPaymentMethodOptionsSetupFutureUsage
};

final class CheckoutPaycoPaymentMethodOptions extends DTO
{
    public CheckoutPaycoPaymentMethodOptionsCaptureMethod $capture_method;

    public CheckoutPaycoPaymentMethodOptionsSetupFutureUsage $setup_future_usage;
}
