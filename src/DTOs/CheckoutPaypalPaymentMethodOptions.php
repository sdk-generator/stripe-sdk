<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    CheckoutAffirmPaymentMethodOptionsCaptureMethod, CheckoutAmazonPayPaymentMethodOptionsSetupFutureUsage
};

final class CheckoutPaypalPaymentMethodOptions extends DTO
{
    public CheckoutAffirmPaymentMethodOptionsCaptureMethod $capture_method;

    #[Length(max: 5000), NullableField]
    public ?string $preferred_locale;

    #[Length(max: 5000), NullableField]
    public ?string $reference;

    public CheckoutAmazonPayPaymentMethodOptionsSetupFutureUsage $setup_future_usage;
}
