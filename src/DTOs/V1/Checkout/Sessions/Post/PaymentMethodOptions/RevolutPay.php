<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Checkout\Sessions\Post\PaymentMethodOptions\{
    RevolutPayCaptureMethod, RevolutPaySetupFutureUsage
};

final class RevolutPay extends DTO
{
    public RevolutPayCaptureMethod $capture_method;

    public RevolutPaySetupFutureUsage $setup_future_usage;
}
