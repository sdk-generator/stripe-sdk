<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Boleto;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\SetupFutureUsage7;

final class Option1 extends DTO
{
    public int $expires_after_days;

    public SetupFutureUsage7 $setup_future_usage;
}
