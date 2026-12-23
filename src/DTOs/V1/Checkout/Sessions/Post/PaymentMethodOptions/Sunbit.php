<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Checkout\Sessions\Post\PaymentMethodOptions\{SunbitCaptureMethod, SunbitSetupFutureUsage};

final class Sunbit extends DTO
{
    public SunbitCaptureMethod $capture_method;

    public SunbitSetupFutureUsage $setup_future_usage;
}
