<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PaymentIntentPaymentMethodOptionsBlikSetupFutureUsage;

final class PaymentIntentPaymentMethodOptionsBlik extends DTO
{
    public PaymentIntentPaymentMethodOptionsMandateOptionsBlik $mandate_options;

    public PaymentIntentPaymentMethodOptionsBlikSetupFutureUsage $setup_future_usage;
}
