<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Checkout\Sessions\Post\PaymentMethodOptions\SofortSetupFutureUsage;

final class Sofort extends DTO
{
    public SofortSetupFutureUsage $setup_future_usage;
}
