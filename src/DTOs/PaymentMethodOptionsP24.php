<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PaymentMethodOptionsP24SetupFutureUsage;

final class PaymentMethodOptionsP24 extends DTO
{
    public PaymentMethodOptionsP24SetupFutureUsage $setup_future_usage;
}
