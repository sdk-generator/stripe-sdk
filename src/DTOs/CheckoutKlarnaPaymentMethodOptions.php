<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{CaptureMethod, SetupFutureUsage};

final class CheckoutKlarnaPaymentMethodOptions extends DTO
{
    public CaptureMethod $capture_method;

    public SetupFutureUsage $setup_future_usage;
}
