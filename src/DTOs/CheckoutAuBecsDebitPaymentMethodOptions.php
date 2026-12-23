<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\CheckoutAuBecsDebitPaymentMethodOptionsSetupFutureUsage;

final class CheckoutAuBecsDebitPaymentMethodOptions extends DTO
{
    public CheckoutAuBecsDebitPaymentMethodOptionsSetupFutureUsage $setup_future_usage;

    #[Length(max: 5000)]
    public string $target_date;
}
