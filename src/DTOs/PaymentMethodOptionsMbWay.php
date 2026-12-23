<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PaymentMethodOptionsMbWaySetupFutureUsage;

final class PaymentMethodOptionsMbWay extends DTO
{
    public PaymentMethodOptionsMbWaySetupFutureUsage $setup_future_usage;
}
