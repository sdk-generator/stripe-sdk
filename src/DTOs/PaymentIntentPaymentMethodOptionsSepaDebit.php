<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PaymentIntentPaymentMethodOptionsSepaDebitSetupFutureUsage;

final class PaymentIntentPaymentMethodOptionsSepaDebit extends DTO
{
    public PaymentIntentPaymentMethodOptionsMandateOptionsSepaDebit $mandate_options;

    public PaymentIntentPaymentMethodOptionsSepaDebitSetupFutureUsage $setup_future_usage;

    #[Length(max: 5000)]
    public string $target_date;
}
