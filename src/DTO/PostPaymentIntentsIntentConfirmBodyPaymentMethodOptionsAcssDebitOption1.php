<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{SetupFutureUsage7, VerificationMethod};

final class PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsAcssDebitOption1 extends DTO
{
    public PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsAcssDebitOption1MandateOptions $mandate_options;

    public SetupFutureUsage7 $setup_future_usage;

    #[Length(max: 5000)]
    public string $target_date;

    public VerificationMethod $verification_method;
}
