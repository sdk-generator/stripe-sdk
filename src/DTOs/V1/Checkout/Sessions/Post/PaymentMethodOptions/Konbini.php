<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\SetupFutureUsage2;

final class Konbini extends DTO
{
    public int $expires_after_days;

    public SetupFutureUsage2 $setup_future_usage;
}
