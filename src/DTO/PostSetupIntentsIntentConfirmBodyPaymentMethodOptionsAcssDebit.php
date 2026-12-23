<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{Currency, VerificationMethod};

final class PostSetupIntentsIntentConfirmBodyPaymentMethodOptionsAcssDebit extends DTO
{
    public Currency $currency;

    public PostSetupIntentsIntentConfirmBodyPaymentMethodOptionsAcssDebitMandateOptions $mandate_options;

    public VerificationMethod $verification_method;
}
