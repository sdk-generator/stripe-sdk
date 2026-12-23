<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PaymentMethodOptionsTwintSetupFutureUsage;

final class PaymentMethodOptionsTwint extends DTO
{
    public PaymentMethodOptionsTwintSetupFutureUsage $setup_future_usage;
}
