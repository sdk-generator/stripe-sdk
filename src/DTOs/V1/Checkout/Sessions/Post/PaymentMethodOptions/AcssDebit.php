<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\AcssDebit\MandateOptions;
use \StripeSDK\Enums\V1\Checkout\Sessions\Post\PaymentMethodOptions\{
    AcssDebitCurrency, AcssDebitSetupFutureUsage, AcssDebitVerificationMethod
};

final class AcssDebit extends DTO
{
    public AcssDebitCurrency $currency;

    public MandateOptions $mandate_options;

    public AcssDebitSetupFutureUsage $setup_future_usage;

    #[Length(max: 5000)]
    public string $target_date;

    public AcssDebitVerificationMethod $verification_method;
}
