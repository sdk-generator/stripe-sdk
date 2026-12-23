<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Scalapay;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\CaptureMethod5;

final class Option1 extends DTO
{
    public CaptureMethod5 $capture_method;
}
