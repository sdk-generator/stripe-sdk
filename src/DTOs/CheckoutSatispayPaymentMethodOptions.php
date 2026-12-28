<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\CheckoutAffirmPaymentMethodOptionsCaptureMethod;

final class CheckoutSatispayPaymentMethodOptions extends DTO
{
    public CheckoutAffirmPaymentMethodOptionsCaptureMethod $capture_method;
}
