<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PaymentMethodOptionsIdealSetupFutureUsage;

final class PaymentMethodOptionsIdeal extends DTO
{
    public PaymentMethodOptionsIdealSetupFutureUsage $setup_future_usage;
}
