<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\CheckoutSofortPaymentMethodOptionsSetupFutureUsage;

final class CheckoutSofortPaymentMethodOptions extends DTO
{
    public CheckoutSofortPaymentMethodOptionsSetupFutureUsage $setup_future_usage;
}
