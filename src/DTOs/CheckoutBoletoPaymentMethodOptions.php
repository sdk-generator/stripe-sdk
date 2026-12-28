<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\CheckoutAcssDebitPaymentMethodOptionsSetupFutureUsage;

final class CheckoutBoletoPaymentMethodOptions extends DTO
{
    #[Required]
    public int $expires_after_days;

    public CheckoutAcssDebitPaymentMethodOptionsSetupFutureUsage $setup_future_usage;
}
