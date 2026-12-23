<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PaymentMethodOptionsFpxSetupFutureUsage;

final class PaymentMethodOptionsFpx extends DTO
{
    public PaymentMethodOptionsFpxSetupFutureUsage $setup_future_usage;
}
