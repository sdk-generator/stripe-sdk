<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Paypal;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Checkout\Sessions\Post\PaymentMethodOptions\{
    BlikSetupFutureUsage, PaypalCaptureMethod, PaypalPreferredLocale
};

final class Option1 extends DTO
{
    public PaypalCaptureMethod $capture_method;

    public PaypalPreferredLocale $preferred_locale;

    #[Length(max: 127)]
    public string $reference;

    #[Length(max: 32)]
    public string $risk_correlation_id;

    public BlikSetupFutureUsage $setup_future_usage;
}
