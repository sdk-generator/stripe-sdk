<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\CheckoutP24PaymentMethodOptionsSetupFutureUsage;

final class CheckoutP24PaymentMethodOptions extends DTO
{
    public CheckoutP24PaymentMethodOptionsSetupFutureUsage $setup_future_usage;
}
