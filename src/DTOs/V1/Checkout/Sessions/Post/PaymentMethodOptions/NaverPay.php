<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Checkout\Sessions\Post\PaymentMethodOptions\{NaverPayCaptureMethod, NaverPaySetupFutureUsage};

final class NaverPay extends DTO
{
    public NaverPayCaptureMethod $capture_method;

    public NaverPaySetupFutureUsage $setup_future_usage;
}
