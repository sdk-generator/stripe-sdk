<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PaymentMethodOptionsOxxoSetupFutureUsage;

final class PaymentMethodOptionsOxxo extends DTO
{
    #[Required]
    public int $expires_after_days;

    public PaymentMethodOptionsOxxoSetupFutureUsage $setup_future_usage;
}
