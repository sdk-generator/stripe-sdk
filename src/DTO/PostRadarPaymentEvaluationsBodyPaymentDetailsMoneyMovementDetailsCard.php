<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{PaymentType, SetupFutureUsage4};

final class PostRadarPaymentEvaluationsBodyPaymentDetailsMoneyMovementDetailsCard extends DTO
{
    public SetupFutureUsage4 $customer_presence;

    public PaymentType $payment_type;
}
