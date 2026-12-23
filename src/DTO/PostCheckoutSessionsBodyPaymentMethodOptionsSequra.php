<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\CaptureMethod;

final class PostCheckoutSessionsBodyPaymentMethodOptionsSequra extends DTO
{
    public CaptureMethod $capture_method;
}
