<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PaymentIntentPaymentMethodOptionsPaytoSetupFutureUsage;

final class PaymentIntentPaymentMethodOptionsPayto extends DTO
{
    public PaymentIntentPaymentMethodOptionsMandateOptionsPayto $mandate_options;

    public PaymentIntentPaymentMethodOptionsPaytoSetupFutureUsage $setup_future_usage;
}
