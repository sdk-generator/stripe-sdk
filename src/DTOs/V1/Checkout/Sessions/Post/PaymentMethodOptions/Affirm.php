<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Checkout\Sessions\Post\PaymentMethodOptions\{AffirmCaptureMethod, AffirmSetupFutureUsage};

final class Affirm extends DTO
{
    public AffirmCaptureMethod $capture_method;

    public AffirmSetupFutureUsage $setup_future_usage;
}
