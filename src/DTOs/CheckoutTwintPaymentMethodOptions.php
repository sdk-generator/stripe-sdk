<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\CheckoutAmazonPayPaymentMethodOptionsSetupFutureUsage;

final class CheckoutTwintPaymentMethodOptions extends DTO
{
    public CheckoutAmazonPayPaymentMethodOptionsSetupFutureUsage $setup_future_usage;
}
