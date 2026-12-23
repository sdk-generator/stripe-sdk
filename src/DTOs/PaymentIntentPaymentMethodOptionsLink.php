<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{CaptureMethod, SetupFutureUsage3};

final class PaymentIntentPaymentMethodOptionsLink extends DTO
{
    public CaptureMethod $capture_method;

    public SetupFutureUsage3 $setup_future_usage;
}
