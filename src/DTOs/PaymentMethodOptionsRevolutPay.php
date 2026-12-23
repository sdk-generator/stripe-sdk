<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{PaymentMethodOptionsRevolutPayCaptureMethod, PaymentMethodOptionsRevolutPaySetupFutureUsage};

final class PaymentMethodOptionsRevolutPay extends DTO
{
    public PaymentMethodOptionsRevolutPayCaptureMethod $capture_method;

    public PaymentMethodOptionsRevolutPaySetupFutureUsage $setup_future_usage;
}
