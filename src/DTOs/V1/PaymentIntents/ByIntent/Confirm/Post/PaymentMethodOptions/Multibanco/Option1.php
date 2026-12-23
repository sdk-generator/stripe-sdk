<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Multibanco;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Multibanco\Option1SetupFutureUsage;

final class Option1 extends DTO
{
    public Option1SetupFutureUsage $setup_future_usage;
}
