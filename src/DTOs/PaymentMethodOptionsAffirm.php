<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    CheckoutAffirmPaymentMethodOptionsCaptureMethod, CheckoutAffirmPaymentMethodOptionsSetupFutureUsage
};

final class PaymentMethodOptionsAffirm extends DTO
{
    public CheckoutAffirmPaymentMethodOptionsCaptureMethod $capture_method;

    #[Length(max: 30)]
    public string $preferred_locale;

    public CheckoutAffirmPaymentMethodOptionsSetupFutureUsage $setup_future_usage;
}
