<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    CheckoutAcssDebitPaymentMethodOptionsCurrency, CheckoutAcssDebitPaymentMethodOptionsVerificationMethod
};

final class SetupIntentPaymentMethodOptionsAcssDebit extends DTO
{
    public ?CheckoutAcssDebitPaymentMethodOptionsCurrency $currency;

    public SetupIntentPaymentMethodOptionsMandateOptionsAcssDebit $mandate_options;

    public CheckoutAcssDebitPaymentMethodOptionsVerificationMethod $verification_method;
}
