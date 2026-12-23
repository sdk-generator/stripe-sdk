<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\CheckoutEpsPaymentMethodOptionsSetupFutureUsage;

final class CheckoutEpsPaymentMethodOptions extends DTO
{
    public CheckoutEpsPaymentMethodOptionsSetupFutureUsage $setup_future_usage;
}
