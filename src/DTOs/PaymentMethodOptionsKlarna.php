<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{CaptureMethod, SetupFutureUsage};

final class PaymentMethodOptionsKlarna extends DTO
{
    public CaptureMethod $capture_method;

    #[Length(max: 5000), NullableField]
    public ?string $preferred_locale;

    public SetupFutureUsage $setup_future_usage;
}
