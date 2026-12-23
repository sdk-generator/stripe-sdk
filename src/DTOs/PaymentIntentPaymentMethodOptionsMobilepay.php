<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    PaymentIntentPaymentMethodOptionsMobilepayCaptureMethod, PaymentIntentPaymentMethodOptionsMobilepaySetupFutureUsage
};

final class PaymentIntentPaymentMethodOptionsMobilepay extends DTO
{
    public PaymentIntentPaymentMethodOptionsMobilepayCaptureMethod $capture_method;

    public PaymentIntentPaymentMethodOptionsMobilepaySetupFutureUsage $setup_future_usage;
}
