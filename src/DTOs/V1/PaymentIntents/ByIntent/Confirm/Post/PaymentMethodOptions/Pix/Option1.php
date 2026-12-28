<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Pix;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Pix\Option1\MandateOptions;
use \StripeSDK\Enums\{
    CheckoutAmazonPayPaymentMethodOptionsSetupFutureUsage, CheckoutPixPaymentMethodOptionsAmountIncludesIof
};

final class Option1 extends DTO
{
    public CheckoutPixPaymentMethodOptionsAmountIncludesIof $amount_includes_iof;

    public int $expires_after_seconds;

    public int $expires_at;

    public MandateOptions $mandate_options;

    public CheckoutAmazonPayPaymentMethodOptionsSetupFutureUsage $setup_future_usage;
}
