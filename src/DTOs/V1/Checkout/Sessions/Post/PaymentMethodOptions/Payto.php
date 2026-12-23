<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\Payto\MandateOptions;
use \StripeSDK\Enums\SetupFutureUsage3;

final class Payto extends DTO
{
    public MandateOptions $mandate_options;

    public SetupFutureUsage3 $setup_future_usage;
}
