<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{CaptureMethod5, PreferredLocale, SetupFutureUsage6};

final class Paypal extends DTO
{
    public CaptureMethod5 $capture_method;

    public PreferredLocale $preferred_locale;

    #[Length(max: 127)]
    public string $reference;

    #[Length(max: 32)]
    public string $risk_correlation_id;

    public SetupFutureUsage6 $setup_future_usage;
}
