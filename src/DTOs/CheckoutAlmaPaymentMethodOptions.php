<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\CheckoutAlmaPaymentMethodOptionsCaptureMethod;

final class CheckoutAlmaPaymentMethodOptions extends DTO
{
    public CheckoutAlmaPaymentMethodOptionsCaptureMethod $capture_method;
}
