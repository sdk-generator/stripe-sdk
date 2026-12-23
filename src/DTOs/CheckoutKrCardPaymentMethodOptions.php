<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    CheckoutKrCardPaymentMethodOptionsCaptureMethod, CheckoutKrCardPaymentMethodOptionsSetupFutureUsage
};

final class CheckoutKrCardPaymentMethodOptions extends DTO
{
    public CheckoutKrCardPaymentMethodOptionsCaptureMethod $capture_method;

    public CheckoutKrCardPaymentMethodOptionsSetupFutureUsage $setup_future_usage;
}
