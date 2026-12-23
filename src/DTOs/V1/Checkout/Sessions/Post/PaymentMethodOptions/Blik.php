<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\Blik\MandateOptions;
use \StripeSDK\Enums\SetupFutureUsage6;

final class Blik extends DTO
{
    public MandateOptions $mandate_options;

    public SetupFutureUsage6 $setup_future_usage;
}
