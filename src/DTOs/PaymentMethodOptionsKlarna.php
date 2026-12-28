<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    CheckoutAcssDebitPaymentMethodOptionsSetupFutureUsage, CheckoutAffirmPaymentMethodOptionsCaptureMethod
};

final class PaymentMethodOptionsKlarna extends DTO
{
    public CheckoutAffirmPaymentMethodOptionsCaptureMethod $capture_method;

    #[Length(max: 5000), NullableField]
    public ?string $preferred_locale;

    public CheckoutAcssDebitPaymentMethodOptionsSetupFutureUsage $setup_future_usage;
}
