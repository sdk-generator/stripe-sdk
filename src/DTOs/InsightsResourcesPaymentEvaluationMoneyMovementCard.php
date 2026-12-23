<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{CustomerPresence, PaymentType};

final class InsightsResourcesPaymentEvaluationMoneyMovementCard extends DTO
{
    public ?CustomerPresence $customer_presence;

    public ?PaymentType $payment_type;
}
