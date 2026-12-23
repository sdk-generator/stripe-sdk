<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Checkout\Sessions\Post\PaymentMethodOptions\OxxoSetupFutureUsage;

final class Oxxo extends DTO
{
    public int $expires_after_days;

    public OxxoSetupFutureUsage $setup_future_usage;
}
