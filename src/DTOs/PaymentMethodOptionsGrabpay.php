<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PaymentMethodOptionsGrabpaySetupFutureUsage;

final class PaymentMethodOptionsGrabpay extends DTO
{
    public PaymentMethodOptionsGrabpaySetupFutureUsage $setup_future_usage;
}
