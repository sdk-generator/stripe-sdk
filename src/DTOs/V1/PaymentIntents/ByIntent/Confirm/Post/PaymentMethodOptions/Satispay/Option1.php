<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Satispay;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{CaptureMethod5, SetupFutureUsage7};

final class Option1 extends DTO
{
    public CaptureMethod5 $capture_method;

    public SetupFutureUsage7 $setup_future_usage;
}
