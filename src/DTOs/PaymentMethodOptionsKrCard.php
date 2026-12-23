<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{PaymentMethodOptionsKrCardCaptureMethod, PaymentMethodOptionsKrCardSetupFutureUsage};

final class PaymentMethodOptionsKrCard extends DTO
{
    public PaymentMethodOptionsKrCardCaptureMethod $capture_method;

    public PaymentMethodOptionsKrCardSetupFutureUsage $setup_future_usage;
}
