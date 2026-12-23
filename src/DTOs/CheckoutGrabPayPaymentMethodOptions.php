<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\CheckoutGrabPayPaymentMethodOptionsSetupFutureUsage;

final class CheckoutGrabPayPaymentMethodOptions extends DTO
{
    public CheckoutGrabPayPaymentMethodOptionsSetupFutureUsage $setup_future_usage;
}
