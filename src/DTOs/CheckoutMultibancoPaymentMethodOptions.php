<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\CheckoutMultibancoPaymentMethodOptionsSetupFutureUsage;

final class CheckoutMultibancoPaymentMethodOptions extends DTO
{
    public CheckoutMultibancoPaymentMethodOptionsSetupFutureUsage $setup_future_usage;
}
