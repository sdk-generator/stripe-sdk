<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PaymentMethodOptionsGiropaySetupFutureUsage;

final class PaymentMethodOptionsGiropay extends DTO
{
    public PaymentMethodOptionsGiropaySetupFutureUsage $setup_future_usage;
}
