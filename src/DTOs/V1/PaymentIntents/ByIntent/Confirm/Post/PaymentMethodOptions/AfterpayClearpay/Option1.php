<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\AfterpayClearpay;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\AfterpayClearpay\{
    Option1CaptureMethod, Option1SetupFutureUsage
};

final class Option1 extends DTO
{
    public Option1CaptureMethod $capture_method;

    #[Length(max: 128)]
    public string $reference;

    public Option1SetupFutureUsage $setup_future_usage;
}
