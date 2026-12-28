<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Blik;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Blik\Option1\MandateOptions;
use \StripeSDK\Enums\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Blik\Option1SetupFutureUsage;

final class Option1 extends DTO
{
    #[Length(max: 5000)]
    public string $code;

    public MandateOptions $mandate_options;

    public Option1SetupFutureUsage $setup_future_usage;
}
