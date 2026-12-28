<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Paypal;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Paypal\{
    Option1CaptureMethod, Option1PreferredLocale, Option1SetupFutureUsage
};

final class Option1 extends DTO
{
    public Option1CaptureMethod $capture_method;

    public Option1PreferredLocale $preferred_locale;

    #[Length(max: 127)]
    public string $reference;

    #[Length(max: 32)]
    public string $risk_correlation_id;

    public Option1SetupFutureUsage $setup_future_usage;
}
