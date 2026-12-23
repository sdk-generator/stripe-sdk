<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\CheckoutTwintPaymentMethodOptionsSetupFutureUsage;

final class CheckoutTwintPaymentMethodOptions extends DTO
{
    public CheckoutTwintPaymentMethodOptionsSetupFutureUsage $setup_future_usage;
}
