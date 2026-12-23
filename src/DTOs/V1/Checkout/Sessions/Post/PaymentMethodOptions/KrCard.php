<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Checkout\Sessions\Post\PaymentMethodOptions\{KrCardCaptureMethod, KrCardSetupFutureUsage};

final class KrCard extends DTO
{
    public KrCardCaptureMethod $capture_method;

    public KrCardSetupFutureUsage $setup_future_usage;
}
