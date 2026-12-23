<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostCheckoutSessionsBodyPaymentMethodOptionsKlarnaSubscriptions;
use \StripeSDK\Enums\{CaptureMethod, SetupFutureUsage2};

final class PostCheckoutSessionsBodyPaymentMethodOptionsKlarna extends DTO
{
    public CaptureMethod $capture_method;

    public SetupFutureUsage2 $setup_future_usage;

    public PostCheckoutSessionsBodyPaymentMethodOptionsKlarnaSubscriptions|string $subscriptions;
}
