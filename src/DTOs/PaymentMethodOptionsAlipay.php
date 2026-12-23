<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PaymentMethodOptionsAlipaySetupFutureUsage;

final class PaymentMethodOptionsAlipay extends DTO
{
    public PaymentMethodOptionsAlipaySetupFutureUsage $setup_future_usage;
}
