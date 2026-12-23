<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{CaptureMethod, SetupFutureUsage3};

final class RevolutPay extends DTO
{
    public CaptureMethod $capture_method;

    public SetupFutureUsage3 $setup_future_usage;
}
