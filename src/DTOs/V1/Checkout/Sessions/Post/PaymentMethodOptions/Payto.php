<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\Payto\MandateOptions;
use \StripeSDK\Enums\CheckoutAmazonPayPaymentMethodOptionsSetupFutureUsage;

final class Payto extends DTO
{
    public MandateOptions $mandate_options;

    public CheckoutAmazonPayPaymentMethodOptionsSetupFutureUsage $setup_future_usage;
}
