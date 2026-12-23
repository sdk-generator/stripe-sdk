<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{Currency, VerificationMethod};

final class SetupIntentPaymentMethodOptionsAcssDebit extends DTO
{
    public ?Currency $currency;

    public SetupIntentPaymentMethodOptionsMandateOptionsAcssDebit $mandate_options;

    public VerificationMethod $verification_method;
}
