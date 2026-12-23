<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Checkout\Sessions\Post\PaymentMethodOptions\{
    PaypalCaptureMethod, PaypalPreferredLocale, PaypalSetupFutureUsage
};

final class Paypal extends DTO
{
    public PaypalCaptureMethod $capture_method;

    public PaypalPreferredLocale $preferred_locale;

    #[Length(max: 127)]
    public string $reference;

    #[Length(max: 32)]
    public string $risk_correlation_id;

    public PaypalSetupFutureUsage $setup_future_usage;
}
