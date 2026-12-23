<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostCheckoutSessionsBodyPaymentMethodOptionsKlarnaSubscriptions;
use \StripeSDK\Enums\V1\Checkout\Sessions\Post\PaymentMethodOptions\{KlarnaCaptureMethod, KlarnaSetupFutureUsage};

final class Klarna extends DTO
{
    public KlarnaCaptureMethod $capture_method;

    public KlarnaSetupFutureUsage $setup_future_usage;

    public PostCheckoutSessionsBodyPaymentMethodOptionsKlarnaSubscriptions|string $subscriptions;
}
