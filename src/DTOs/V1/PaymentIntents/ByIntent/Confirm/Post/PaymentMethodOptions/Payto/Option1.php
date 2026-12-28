<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Payto;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Payto\Option1\MandateOptions;
use \StripeSDK\Enums\V1\Checkout\Sessions\Post\PaymentMethodOptions\BlikSetupFutureUsage;

final class Option1 extends DTO
{
    public MandateOptions $mandate_options;

    public BlikSetupFutureUsage $setup_future_usage;
}
