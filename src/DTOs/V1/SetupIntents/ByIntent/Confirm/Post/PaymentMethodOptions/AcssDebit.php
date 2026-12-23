<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions\AcssDebit\MandateOptions;
use \StripeSDK\Enums\{Currency, VerificationMethod};

final class AcssDebit extends DTO
{
    public Currency $currency;

    public MandateOptions $mandate_options;

    public VerificationMethod $verification_method;
}
