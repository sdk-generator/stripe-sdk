<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\SetupFutureUsage2;

final class P24 extends DTO
{
    public SetupFutureUsage2 $setup_future_usage;

    public bool $tos_shown_and_accepted;
}
