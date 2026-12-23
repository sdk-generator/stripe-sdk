<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\SetupFutureUsage2;

final class PaymentIntentPaymentMethodOptionsEps extends DTO
{
    public SetupFutureUsage2 $setup_future_usage;
}
