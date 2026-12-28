<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    CheckoutAcssDebitPaymentMethodOptionsSetupFutureUsage, CheckoutAcssDebitPaymentMethodOptionsVerificationMethod
};

final class PaymentIntentPaymentMethodOptionsAcssDebit extends DTO
{
    public PaymentIntentPaymentMethodOptionsMandateOptionsAcssDebit $mandate_options;

    public CheckoutAcssDebitPaymentMethodOptionsSetupFutureUsage $setup_future_usage;

    #[Length(max: 5000)]
    public string $target_date;

    public CheckoutAcssDebitPaymentMethodOptionsVerificationMethod $verification_method;
}
