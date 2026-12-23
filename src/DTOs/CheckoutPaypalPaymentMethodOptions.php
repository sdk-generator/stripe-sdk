<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{CaptureMethod, SetupFutureUsage3};

final class CheckoutPaypalPaymentMethodOptions extends DTO
{
    public CaptureMethod $capture_method;

    #[Length(max: 5000), NullableField]
    public ?string $preferred_locale;

    #[Length(max: 5000), NullableField]
    public ?string $reference;

    public SetupFutureUsage3 $setup_future_usage;
}
