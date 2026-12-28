<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\V1\Checkout\Sessions\Post\PaymentMethodOptions\Klarna\Subscriptions;
use \StripeSDK\Enums\{
    CheckoutAffirmPaymentMethodOptionsCaptureMethod, CheckoutAffirmPaymentMethodOptionsSetupFutureUsage
};

final class Klarna extends DTO
{
    public CheckoutAffirmPaymentMethodOptionsCaptureMethod $capture_method;

    public CheckoutAffirmPaymentMethodOptionsSetupFutureUsage $setup_future_usage;

    public Subscriptions|string $subscriptions;
}
