<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Scalapay;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Scalapay\Option1CaptureMethod;

final class Option1 extends DTO
{
    public Option1CaptureMethod $capture_method;
}
