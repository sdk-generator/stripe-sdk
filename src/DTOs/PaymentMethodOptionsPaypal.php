<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{PaymentMethodOptionsPaypalCaptureMethod, PaymentMethodOptionsPaypalSetupFutureUsage};

final class PaymentMethodOptionsPaypal extends DTO
{
    public PaymentMethodOptionsPaypalCaptureMethod $capture_method;

    #[Length(max: 5000), NullableField]
    public ?string $preferred_locale;

    #[Length(max: 5000), NullableField]
    public ?string $reference;

    public PaymentMethodOptionsPaypalSetupFutureUsage $setup_future_usage;
}
