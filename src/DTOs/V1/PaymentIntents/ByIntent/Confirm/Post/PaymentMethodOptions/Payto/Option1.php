<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Payto;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Payto\Option1\MandateOptions;
use \StripeSDK\Enums\SetupFutureUsage6;

final class Option1 extends DTO
{
    public MandateOptions $mandate_options;

    public SetupFutureUsage6 $setup_future_usage;
}
