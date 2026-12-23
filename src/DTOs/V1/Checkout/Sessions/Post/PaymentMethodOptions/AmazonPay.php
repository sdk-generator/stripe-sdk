<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Checkout\Sessions\Post\PaymentMethodOptions\{AmazonPayCaptureMethod, AmazonPaySetupFutureUsage};

final class AmazonPay extends DTO
{
    public AmazonPayCaptureMethod $capture_method;

    public AmazonPaySetupFutureUsage $setup_future_usage;
}
