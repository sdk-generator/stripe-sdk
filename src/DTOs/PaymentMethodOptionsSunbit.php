<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{PaymentMethodOptionsSunbitCaptureMethod, PaymentMethodOptionsSunbitSetupFutureUsage};

final class PaymentMethodOptionsSunbit extends DTO
{
    public PaymentMethodOptionsSunbitCaptureMethod $capture_method;

    public PaymentMethodOptionsSunbitSetupFutureUsage $setup_future_usage;
}
