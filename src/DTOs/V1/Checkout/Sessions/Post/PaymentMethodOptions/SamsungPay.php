<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Checkout\Sessions\Post\PaymentMethodOptions\{
    SamsungPayCaptureMethod, SamsungPaySetupFutureUsage
};

final class SamsungPay extends DTO
{
    public SamsungPayCaptureMethod $capture_method;

    public SamsungPaySetupFutureUsage $setup_future_usage;
}
