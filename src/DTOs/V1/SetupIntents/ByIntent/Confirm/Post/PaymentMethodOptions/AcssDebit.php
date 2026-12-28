<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions\AcssDebit\MandateOptions;
use \StripeSDK\Enums\{
    CheckoutAcssDebitPaymentMethodOptionsCurrency, CheckoutAcssDebitPaymentMethodOptionsVerificationMethod
};

final class AcssDebit extends DTO
{
    public CheckoutAcssDebitPaymentMethodOptionsCurrency $currency;

    public MandateOptions $mandate_options;

    public CheckoutAcssDebitPaymentMethodOptionsVerificationMethod $verification_method;
}
