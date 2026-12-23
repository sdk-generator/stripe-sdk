<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    PaymentIntentPaymentMethodOptionsLinkCaptureMethod, PaymentIntentPaymentMethodOptionsLinkSetupFutureUsage
};

final class PaymentIntentPaymentMethodOptionsLink extends DTO
{
    public PaymentIntentPaymentMethodOptionsLinkCaptureMethod $capture_method;

    public PaymentIntentPaymentMethodOptionsLinkSetupFutureUsage $setup_future_usage;
}
