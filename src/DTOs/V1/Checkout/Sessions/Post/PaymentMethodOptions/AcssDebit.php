<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\AcssDebit\MandateOptions;
use \StripeSDK\Enums\{
    CheckoutAcssDebitPaymentMethodOptionsCurrency, CheckoutAcssDebitPaymentMethodOptionsSetupFutureUsage,
    CheckoutAcssDebitPaymentMethodOptionsVerificationMethod
};

final class AcssDebit extends DTO
{
    public CheckoutAcssDebitPaymentMethodOptionsCurrency $currency;

    public MandateOptions $mandate_options;

    public CheckoutAcssDebitPaymentMethodOptionsSetupFutureUsage $setup_future_usage;

    #[Length(max: 5000)]
    public string $target_date;

    public CheckoutAcssDebitPaymentMethodOptionsVerificationMethod $verification_method;
}
