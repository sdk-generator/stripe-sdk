<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Twint;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\CheckoutAmazonPayPaymentMethodOptionsSetupFutureUsage;

final class Option1 extends DTO
{
    public CheckoutAmazonPayPaymentMethodOptionsSetupFutureUsage $setup_future_usage;
}
