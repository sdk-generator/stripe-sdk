<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\CheckoutIdealPaymentMethodOptionsSetupFutureUsage;

final class CheckoutIdealPaymentMethodOptions extends DTO
{
    public CheckoutIdealPaymentMethodOptionsSetupFutureUsage $setup_future_usage;
}
