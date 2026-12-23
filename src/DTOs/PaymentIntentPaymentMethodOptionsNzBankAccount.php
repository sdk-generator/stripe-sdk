<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PaymentIntentPaymentMethodOptionsNzBankAccountSetupFutureUsage;

final class PaymentIntentPaymentMethodOptionsNzBankAccount extends DTO
{
    public PaymentIntentPaymentMethodOptionsNzBankAccountSetupFutureUsage $setup_future_usage;

    #[Length(max: 5000)]
    public string $target_date;
}
