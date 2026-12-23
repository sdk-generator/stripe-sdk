<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PaymentMethodOptionsPaynowSetupFutureUsage;

final class PaymentMethodOptionsPaynow extends DTO
{
    public PaymentMethodOptionsPaynowSetupFutureUsage $setup_future_usage;
}
