<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{CaptureMethod5, PreferredLocale2, SetupFutureUsage};

final class PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsKlarnaOption1 extends DTO
{
    public CaptureMethod5 $capture_method;

    public PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsKlarnaOption1OnDemand $on_demand;

    public PreferredLocale2 $preferred_locale;

    public SetupFutureUsage $setup_future_usage;

    /** @var string|array<array-key, mixed> */
    public string|array $subscriptions;
}
