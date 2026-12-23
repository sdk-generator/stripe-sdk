<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Checkout\Sessions\Post\PaymentMethodOptions\{LinkCaptureMethod, LinkSetupFutureUsage};

final class Link extends DTO
{
    public LinkCaptureMethod $capture_method;

    public LinkSetupFutureUsage $setup_future_usage;
}
