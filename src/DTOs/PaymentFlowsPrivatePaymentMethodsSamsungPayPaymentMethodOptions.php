<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{CaptureMethod, SetupFutureUsage2};

final class PaymentFlowsPrivatePaymentMethodsSamsungPayPaymentMethodOptions extends DTO
{
    public CaptureMethod $capture_method;

    public SetupFutureUsage2 $setup_future_usage;
}
