<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\SamsungPay;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\SamsungPay\{
    Option1CaptureMethod, Option1SetupFutureUsage
};

final class Option1 extends DTO
{
    public Option1CaptureMethod $capture_method;

    public Option1SetupFutureUsage $setup_future_usage;
}
