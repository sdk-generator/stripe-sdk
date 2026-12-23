<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    CheckoutAmazonPayPaymentMethodOptionsCaptureMethod, CheckoutAmazonPayPaymentMethodOptionsSetupFutureUsage
};

final class CheckoutAmazonPayPaymentMethodOptions extends DTO
{
    public CheckoutAmazonPayPaymentMethodOptionsCaptureMethod $capture_method;

    public CheckoutAmazonPayPaymentMethodOptionsSetupFutureUsage $setup_future_usage;
}
