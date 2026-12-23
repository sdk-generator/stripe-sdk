<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\SetupFutureUsage3;

final class PaymentIntentPaymentMethodOptionsPayto extends DTO
{
    public PaymentIntentPaymentMethodOptionsMandateOptionsPayto $mandate_options;

    public SetupFutureUsage3 $setup_future_usage;
}
