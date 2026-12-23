<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\CaptureMethod;

final class Scalapay extends DTO
{
    public CaptureMethod $capture_method;
}
