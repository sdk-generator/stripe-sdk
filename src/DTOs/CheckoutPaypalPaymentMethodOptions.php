<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    CheckoutPaypalPaymentMethodOptionsCaptureMethod, CheckoutPaypalPaymentMethodOptionsSetupFutureUsage
};

final class CheckoutPaypalPaymentMethodOptions extends DTO
{
    public CheckoutPaypalPaymentMethodOptionsCaptureMethod $capture_method;

    #[Length(max: 5000), NullableField]
    public ?string $preferred_locale;

    #[Length(max: 5000), NullableField]
    public ?string $reference;

    public CheckoutPaypalPaymentMethodOptionsSetupFutureUsage $setup_future_usage;
}
