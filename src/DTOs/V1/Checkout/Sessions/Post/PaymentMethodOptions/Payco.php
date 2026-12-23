<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Checkout\Sessions\Post\PaymentMethodOptions\{PaycoCaptureMethod, PaycoSetupFutureUsage};

final class Payco extends DTO
{
    public PaycoCaptureMethod $capture_method;

    public PaycoSetupFutureUsage $setup_future_usage;
}
