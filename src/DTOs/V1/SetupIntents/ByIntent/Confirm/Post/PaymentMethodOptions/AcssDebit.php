<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions\AcssDebit\MandateOptions;
use \StripeSDK\Enums\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions\{
    AcssDebitCurrency, AcssDebitVerificationMethod
};

final class AcssDebit extends DTO
{
    public AcssDebitCurrency $currency;

    public MandateOptions $mandate_options;

    public AcssDebitVerificationMethod $verification_method;
}
