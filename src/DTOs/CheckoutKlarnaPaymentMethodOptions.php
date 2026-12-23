<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    CheckoutKlarnaPaymentMethodOptionsCaptureMethod, CheckoutKlarnaPaymentMethodOptionsSetupFutureUsage
};

final class CheckoutKlarnaPaymentMethodOptions extends DTO
{
    public CheckoutKlarnaPaymentMethodOptionsCaptureMethod $capture_method;

    public CheckoutKlarnaPaymentMethodOptionsSetupFutureUsage $setup_future_usage;
}
