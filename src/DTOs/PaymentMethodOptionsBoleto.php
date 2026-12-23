<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PaymentMethodOptionsBoletoSetupFutureUsage;

final class PaymentMethodOptionsBoleto extends DTO
{
    #[Required]
    public int $expires_after_days;

    public PaymentMethodOptionsBoletoSetupFutureUsage $setup_future_usage;
}
