<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    SetupIntentPaymentMethodOptionsAcssDebitCurrency, SetupIntentPaymentMethodOptionsAcssDebitVerificationMethod
};

final class SetupIntentPaymentMethodOptionsAcssDebit extends DTO
{
    public ?SetupIntentPaymentMethodOptionsAcssDebitCurrency $currency;

    public SetupIntentPaymentMethodOptionsMandateOptionsAcssDebit $mandate_options;

    public SetupIntentPaymentMethodOptionsAcssDebitVerificationMethod $verification_method;
}
