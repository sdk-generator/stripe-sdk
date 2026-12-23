<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    CheckoutCashappPaymentMethodOptionsCaptureMethod, CheckoutCashappPaymentMethodOptionsSetupFutureUsage
};

final class CheckoutCashappPaymentMethodOptions extends DTO
{
    public CheckoutCashappPaymentMethodOptionsCaptureMethod $capture_method;

    public CheckoutCashappPaymentMethodOptionsSetupFutureUsage $setup_future_usage;
}
