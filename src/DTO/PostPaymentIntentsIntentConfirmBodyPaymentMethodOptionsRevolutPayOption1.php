<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{CaptureMethod5, SetupFutureUsage6};

final class PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsRevolutPayOption1 extends DTO
{
    public CaptureMethod5 $capture_method;

    public SetupFutureUsage6 $setup_future_usage;
}
