<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Klarna;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Klarna\Option1\OnDemand;
use \StripeSDK\Enums\CheckoutAcssDebitPaymentMethodOptionsSetupFutureUsage;
use \StripeSDK\Enums\V1\Checkout\Sessions\Post\PaymentMethodOptions\PaypalCaptureMethod;
use \StripeSDK\Enums\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Klarna\Option1PreferredLocale;

final class Option1 extends DTO
{
    public PaypalCaptureMethod $capture_method;

    public OnDemand $on_demand;

    public Option1PreferredLocale $preferred_locale;

    public CheckoutAcssDebitPaymentMethodOptionsSetupFutureUsage $setup_future_usage;

    /** @var string|array<array-key, mixed> */
    public string|array $subscriptions;
}
