<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Konbini;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Konbini\Option1SetupFutureUsage;

final class Option1 extends DTO
{
    public string $confirmation_number;

    public int|string $expires_after_days;

    public int|string $expires_at;

    public string $product_description;

    public Option1SetupFutureUsage $setup_future_usage;
}
