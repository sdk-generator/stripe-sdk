<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    CheckoutAfterpayClearpayPaymentMethodOptionsCaptureMethod,
    CheckoutAfterpayClearpayPaymentMethodOptionsSetupFutureUsage
};

final class CheckoutAfterpayClearpayPaymentMethodOptions extends DTO
{
    public CheckoutAfterpayClearpayPaymentMethodOptionsCaptureMethod $capture_method;

    public CheckoutAfterpayClearpayPaymentMethodOptionsSetupFutureUsage $setup_future_usage;
}
