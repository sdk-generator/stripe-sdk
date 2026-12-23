<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\CheckoutBoletoPaymentMethodOptionsSetupFutureUsage;

final class CheckoutBoletoPaymentMethodOptions extends DTO
{
    #[Required]
    public int $expires_after_days;

    public CheckoutBoletoPaymentMethodOptionsSetupFutureUsage $setup_future_usage;
}
