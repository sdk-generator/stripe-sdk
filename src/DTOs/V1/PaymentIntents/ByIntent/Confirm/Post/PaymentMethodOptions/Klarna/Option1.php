<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Klarna;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Klarna\Option1\OnDemand;
use \StripeSDK\Enums\{CaptureMethod5, PreferredLocale2, SetupFutureUsage};

final class Option1 extends DTO
{
    public CaptureMethod5 $capture_method;

    public OnDemand $on_demand;

    public PreferredLocale2 $preferred_locale;

    public SetupFutureUsage $setup_future_usage;

    /** @var string|array<array-key, mixed> */
    public string|array $subscriptions;
}
