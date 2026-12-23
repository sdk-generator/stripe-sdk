<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PaymentMethodOptionsScalapayCaptureMethod;

final class PaymentMethodOptionsScalapay extends DTO
{
    public PaymentMethodOptionsScalapayCaptureMethod $capture_method;
}
