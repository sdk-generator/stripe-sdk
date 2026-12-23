<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\CheckoutSequraPaymentMethodOptionsCaptureMethod;

final class CheckoutSequraPaymentMethodOptions extends DTO
{
    public CheckoutSequraPaymentMethodOptionsCaptureMethod $capture_method;
}
