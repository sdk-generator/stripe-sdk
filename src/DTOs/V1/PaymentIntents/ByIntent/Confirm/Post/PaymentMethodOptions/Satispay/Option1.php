<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Satispay;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Checkout\Sessions\Post\PaymentMethodOptions\{PaypalCaptureMethod, UpiSetupFutureUsage};

final class Option1 extends DTO
{
    public PaypalCaptureMethod $capture_method;

    public UpiSetupFutureUsage $setup_future_usage;
}
