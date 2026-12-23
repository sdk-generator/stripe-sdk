<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PaymentMethodOptionsPromptpaySetupFutureUsage;

final class PaymentMethodOptionsPromptpay extends DTO
{
    public PaymentMethodOptionsPromptpaySetupFutureUsage $setup_future_usage;
}
