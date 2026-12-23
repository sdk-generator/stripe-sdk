<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{CustomerPresence, PaymentType};

final class PostRadarPaymentEvaluationsBodyPaymentDetailsMoneyMovementDetailsCard extends DTO
{
    public CustomerPresence $customer_presence;

    public PaymentType $payment_type;
}
