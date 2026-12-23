<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\P24;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\SetupFutureUsage2;

final class Option1 extends DTO
{
    public SetupFutureUsage2 $setup_future_usage;

    public bool $tos_shown_and_accepted;
}
