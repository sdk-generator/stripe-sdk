<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\CheckoutOxxoPaymentMethodOptionsSetupFutureUsage;

final class CheckoutOxxoPaymentMethodOptions extends DTO
{
    #[Required]
    public int $expires_after_days;

    public CheckoutOxxoPaymentMethodOptionsSetupFutureUsage $setup_future_usage;
}
