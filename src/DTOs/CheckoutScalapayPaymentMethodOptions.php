<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\CheckoutScalapayPaymentMethodOptionsCaptureMethod;

final class CheckoutScalapayPaymentMethodOptions extends DTO
{
    public CheckoutScalapayPaymentMethodOptionsCaptureMethod $capture_method;
}
