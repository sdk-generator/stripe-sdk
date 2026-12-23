<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\CheckoutSatispayPaymentMethodOptionsCaptureMethod;

final class CheckoutSatispayPaymentMethodOptions extends DTO
{
    public CheckoutSatispayPaymentMethodOptionsCaptureMethod $capture_method;
}
