<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Affirm;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Affirm\{
    Option1CaptureMethod, Option1SetupFutureUsage
};

final class Option1 extends DTO
{
    public Option1CaptureMethod $capture_method;

    #[Length(max: 30)]
    public string $preferred_locale;

    public Option1SetupFutureUsage $setup_future_usage;
}
