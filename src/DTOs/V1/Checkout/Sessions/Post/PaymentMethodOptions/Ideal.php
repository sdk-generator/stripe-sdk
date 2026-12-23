<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Checkout\Sessions\Post\PaymentMethodOptions\IdealSetupFutureUsage;

final class Ideal extends DTO
{
    public IdealSetupFutureUsage $setup_future_usage;
}
