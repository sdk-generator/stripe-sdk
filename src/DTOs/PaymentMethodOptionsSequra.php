<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{PaymentMethodOptionsSequraCaptureMethod, PaymentMethodOptionsSequraSetupFutureUsage};

final class PaymentMethodOptionsSequra extends DTO
{
    public PaymentMethodOptionsSequraCaptureMethod $capture_method;

    public PaymentMethodOptionsSequraSetupFutureUsage $setup_future_usage;
}
