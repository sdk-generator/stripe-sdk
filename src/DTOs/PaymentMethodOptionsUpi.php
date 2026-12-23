<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PaymentMethodOptionsUpiSetupFutureUsage;

final class PaymentMethodOptionsUpi extends DTO
{
    public PaymentMethodOptionsUpiSetupFutureUsage $setup_future_usage;
}
