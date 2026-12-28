<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\AfterpayClearpay;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\CheckoutAffirmPaymentMethodOptionsSetupFutureUsage;
use \StripeSDK\Enums\V1\Checkout\Sessions\Post\PaymentMethodOptions\PaypalCaptureMethod;

final class Option1 extends DTO
{
    public PaypalCaptureMethod $capture_method;

    #[Length(max: 128)]
    public string $reference;

    public CheckoutAffirmPaymentMethodOptionsSetupFutureUsage $setup_future_usage;
}
