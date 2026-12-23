<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    CheckoutMobilepayPaymentMethodOptionsCaptureMethod, CheckoutMobilepayPaymentMethodOptionsSetupFutureUsage
};

final class CheckoutMobilepayPaymentMethodOptions extends DTO
{
    public CheckoutMobilepayPaymentMethodOptionsCaptureMethod $capture_method;

    public CheckoutMobilepayPaymentMethodOptionsSetupFutureUsage $setup_future_usage;
}
