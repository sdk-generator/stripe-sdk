<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Checkout\Sessions\Post\PaymentMethodOptions\{MobilepayCaptureMethod, MobilepaySetupFutureUsage};

final class Mobilepay extends DTO
{
    public MobilepayCaptureMethod $capture_method;

    public MobilepaySetupFutureUsage $setup_future_usage;
}
