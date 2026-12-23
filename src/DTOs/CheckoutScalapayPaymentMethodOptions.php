<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\CaptureMethod;

final class CheckoutScalapayPaymentMethodOptions extends DTO
{
    public CaptureMethod $capture_method;
}
