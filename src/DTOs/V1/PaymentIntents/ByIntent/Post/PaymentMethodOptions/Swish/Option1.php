<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\Swish;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\Swish\Option1SetupFutureUsage;

final class Option1 extends DTO
{
    public string $reference;

    public Option1SetupFutureUsage $setup_future_usage;
}
