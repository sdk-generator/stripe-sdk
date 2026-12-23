<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\CaptureMethod5;

final class PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsScalapayOption1 extends DTO
{
    public CaptureMethod5 $capture_method;
}
