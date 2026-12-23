<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PaymentMethodOptionsCryptoSetupFutureUsage;

final class PaymentMethodOptionsCrypto extends DTO
{
    public PaymentMethodOptionsCryptoSetupFutureUsage $setup_future_usage;
}
