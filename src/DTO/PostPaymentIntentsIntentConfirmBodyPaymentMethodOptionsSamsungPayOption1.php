<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{CaptureMethod5, SetupFutureUsage2};

final class PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsSamsungPayOption1 extends DTO
{
    public CaptureMethod5 $capture_method;

    public SetupFutureUsage2 $setup_future_usage;
}
