<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\CheckoutBilliePaymentMethodOptionsCaptureMethod;

final class CheckoutBilliePaymentMethodOptions extends DTO
{
    public CheckoutBilliePaymentMethodOptionsCaptureMethod $capture_method;
}
