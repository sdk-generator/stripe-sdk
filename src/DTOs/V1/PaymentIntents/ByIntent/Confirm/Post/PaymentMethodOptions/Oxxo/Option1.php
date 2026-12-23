<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Oxxo;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Oxxo\Option1SetupFutureUsage;

final class Option1 extends DTO
{
    public int $expires_after_days;

    public Option1SetupFutureUsage $setup_future_usage;
}
