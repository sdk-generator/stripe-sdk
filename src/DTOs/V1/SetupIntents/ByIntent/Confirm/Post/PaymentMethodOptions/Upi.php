<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Upi\MandateOptions;
use \StripeSDK\Enums\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions\UpiSetupFutureUsage;

final class Upi extends DTO
{
    public MandateOptions $mandate_options;

    public UpiSetupFutureUsage $setup_future_usage;
}
