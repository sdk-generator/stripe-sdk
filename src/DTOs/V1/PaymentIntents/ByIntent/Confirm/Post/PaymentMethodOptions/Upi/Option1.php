<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Upi;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Upi\Option1\MandateOptions;
use \StripeSDK\Enums\SetupFutureUsage7;

final class Option1 extends DTO
{
    public MandateOptions $mandate_options;

    public SetupFutureUsage7 $setup_future_usage;
}
