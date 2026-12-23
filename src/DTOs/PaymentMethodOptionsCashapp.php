<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{PaymentMethodOptionsCashappCaptureMethod, PaymentMethodOptionsCashappSetupFutureUsage};

final class PaymentMethodOptionsCashapp extends DTO
{
    public PaymentMethodOptionsCashappCaptureMethod $capture_method;

    public PaymentMethodOptionsCashappSetupFutureUsage $setup_future_usage;
}
