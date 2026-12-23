<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\CheckoutFpxPaymentMethodOptionsSetupFutureUsage;

final class CheckoutFpxPaymentMethodOptions extends DTO
{
    public CheckoutFpxPaymentMethodOptionsSetupFutureUsage $setup_future_usage;
}
