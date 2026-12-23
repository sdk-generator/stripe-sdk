<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Checkout\Sessions\Post\PaymentMethodOptions\{CashappCaptureMethod, CashappSetupFutureUsage};

final class Cashapp extends DTO
{
    public CashappCaptureMethod $capture_method;

    public CashappSetupFutureUsage $setup_future_usage;
}
