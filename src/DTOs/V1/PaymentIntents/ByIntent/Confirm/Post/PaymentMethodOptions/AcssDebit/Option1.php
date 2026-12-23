<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\AcssDebit;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\AcssDebit\Option1\MandateOptions;
use \StripeSDK\Enums\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\AcssDebit\{
    Option1SetupFutureUsage, Option1VerificationMethod
};

final class Option1 extends DTO
{
    public MandateOptions $mandate_options;

    public Option1SetupFutureUsage $setup_future_usage;

    #[Length(max: 5000)]
    public string $target_date;

    public Option1VerificationMethod $verification_method;
}
