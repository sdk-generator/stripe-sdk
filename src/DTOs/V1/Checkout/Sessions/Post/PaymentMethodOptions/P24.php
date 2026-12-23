<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Checkout\Sessions\Post\PaymentMethodOptions\P24SetupFutureUsage;

final class P24 extends DTO
{
    public P24SetupFutureUsage $setup_future_usage;

    public bool $tos_shown_and_accepted;
}
