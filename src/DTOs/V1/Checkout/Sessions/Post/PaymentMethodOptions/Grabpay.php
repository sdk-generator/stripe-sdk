<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Checkout\Sessions\Post\PaymentMethodOptions\GrabpaySetupFutureUsage;

final class Grabpay extends DTO
{
    public GrabpaySetupFutureUsage $setup_future_usage;
}
