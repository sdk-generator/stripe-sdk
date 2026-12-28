<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\RevolutPay;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Checkout\Sessions\Post\PaymentMethodOptions\{BlikSetupFutureUsage, PaypalCaptureMethod};

final class Option1 extends DTO
{
    public PaypalCaptureMethod $capture_method;

    public BlikSetupFutureUsage $setup_future_usage;
}
