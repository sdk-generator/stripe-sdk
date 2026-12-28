<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\CheckoutAffirmPaymentMethodOptionsSetupFutureUsage;

final class CheckoutGrabPayPaymentMethodOptions extends DTO
{
    public CheckoutAffirmPaymentMethodOptionsSetupFutureUsage $setup_future_usage;
}
