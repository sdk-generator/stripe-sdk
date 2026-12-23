<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PaymentIntentPaymentMethodOptionsEpsSetupFutureUsage;

final class PaymentIntentPaymentMethodOptionsEps extends DTO
{
    public PaymentIntentPaymentMethodOptionsEpsSetupFutureUsage $setup_future_usage;
}
