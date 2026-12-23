<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\SetupFutureUsage2;

final class CheckoutOxxoPaymentMethodOptions extends DTO
{
    #[Required]
    public int $expires_after_days;

    public SetupFutureUsage2 $setup_future_usage;
}
