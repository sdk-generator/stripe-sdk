<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{PaymentMethodOptionsKlarnaCaptureMethod, PaymentMethodOptionsKlarnaSetupFutureUsage};

final class PaymentMethodOptionsKlarna extends DTO
{
    public PaymentMethodOptionsKlarnaCaptureMethod $capture_method;

    #[Length(max: 5000), NullableField]
    public ?string $preferred_locale;

    public PaymentMethodOptionsKlarnaSetupFutureUsage $setup_future_usage;
}
