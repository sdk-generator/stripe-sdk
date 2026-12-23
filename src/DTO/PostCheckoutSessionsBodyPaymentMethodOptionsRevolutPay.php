<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{CaptureMethod, SetupFutureUsage3};

final class PostCheckoutSessionsBodyPaymentMethodOptionsRevolutPay extends DTO
{
    public CaptureMethod $capture_method;

    public SetupFutureUsage3 $setup_future_usage;
}
