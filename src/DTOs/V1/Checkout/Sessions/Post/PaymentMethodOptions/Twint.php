<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Checkout\Sessions\Post\PaymentMethodOptions\TwintSetupFutureUsage;

final class Twint extends DTO
{
    public TwintSetupFutureUsage $setup_future_usage;
}
