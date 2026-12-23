<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PaymentMethodOptionsMultibancoSetupFutureUsage;

final class PaymentMethodOptionsMultibanco extends DTO
{
    public PaymentMethodOptionsMultibancoSetupFutureUsage $setup_future_usage;
}
