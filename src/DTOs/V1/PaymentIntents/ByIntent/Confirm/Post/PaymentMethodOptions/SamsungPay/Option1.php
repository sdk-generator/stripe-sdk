<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\SamsungPay;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{CaptureMethod5, SetupFutureUsage2};

final class Option1 extends DTO
{
    public CaptureMethod5 $capture_method;

    public SetupFutureUsage2 $setup_future_usage;
}
