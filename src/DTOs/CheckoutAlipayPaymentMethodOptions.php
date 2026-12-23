<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\CheckoutAlipayPaymentMethodOptionsSetupFutureUsage;

final class CheckoutAlipayPaymentMethodOptions extends DTO
{
    public CheckoutAlipayPaymentMethodOptionsSetupFutureUsage $setup_future_usage;
}
