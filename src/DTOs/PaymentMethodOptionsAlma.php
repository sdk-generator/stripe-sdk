<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PaymentMethodOptionsAlmaCaptureMethod;

final class PaymentMethodOptionsAlma extends DTO
{
    public PaymentMethodOptionsAlmaCaptureMethod $capture_method;
}
