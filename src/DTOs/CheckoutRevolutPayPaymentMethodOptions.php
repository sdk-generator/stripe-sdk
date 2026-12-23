<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    CheckoutRevolutPayPaymentMethodOptionsCaptureMethod, CheckoutRevolutPayPaymentMethodOptionsSetupFutureUsage
};

final class CheckoutRevolutPayPaymentMethodOptions extends DTO
{
    public CheckoutRevolutPayPaymentMethodOptionsCaptureMethod $capture_method;

    public CheckoutRevolutPayPaymentMethodOptionsSetupFutureUsage $setup_future_usage;
}
