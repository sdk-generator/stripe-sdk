<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostCheckoutSessionsBodyPaymentMethodOptionsKlarnaSubscriptions;
use \StripeSDK\Enums\{CaptureMethod, SetupFutureUsage2};

final class Klarna extends DTO
{
    public CaptureMethod $capture_method;

    public SetupFutureUsage2 $setup_future_usage;

    public PostCheckoutSessionsBodyPaymentMethodOptionsKlarnaSubscriptions|string $subscriptions;
}
