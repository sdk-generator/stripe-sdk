<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\CheckoutGiropayPaymentMethodOptionsSetupFutureUsage;

final class CheckoutGiropayPaymentMethodOptions extends DTO
{
    public CheckoutGiropayPaymentMethodOptionsSetupFutureUsage $setup_future_usage;
}
