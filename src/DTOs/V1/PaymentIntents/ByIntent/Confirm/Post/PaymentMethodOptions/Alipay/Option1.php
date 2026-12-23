<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Alipay;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\SetupFutureUsage6;

final class Option1 extends DTO
{
    public SetupFutureUsage6 $setup_future_usage;
}
