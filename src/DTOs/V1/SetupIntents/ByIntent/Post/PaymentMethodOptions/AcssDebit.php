<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodOptions;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodOptions\AcssDebit\MandateOptions;
use \StripeSDK\Enums\V1\SetupIntents\ByIntent\Post\PaymentMethodOptions\{
    AcssDebitCurrency, AcssDebitVerificationMethod
};

final class AcssDebit extends DTO
{
    public AcssDebitCurrency $currency;

    public MandateOptions $mandate_options;

    public AcssDebitVerificationMethod $verification_method;
}
