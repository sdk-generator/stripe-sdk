<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{PaymentMethodOptionsAffirmCaptureMethod, PaymentMethodOptionsAffirmSetupFutureUsage};

final class PaymentMethodOptionsAffirm extends DTO
{
    public PaymentMethodOptionsAffirmCaptureMethod $capture_method;

    #[Length(max: 30)]
    public string $preferred_locale;

    public PaymentMethodOptionsAffirmSetupFutureUsage $setup_future_usage;
}
