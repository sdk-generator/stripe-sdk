<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    InsightsResourcesPaymentEvaluationMoneyMovementCardCustomerPresence,
    InsightsResourcesPaymentEvaluationMoneyMovementCardPaymentType
};

final class InsightsResourcesPaymentEvaluationMoneyMovementCard extends DTO
{
    public ?InsightsResourcesPaymentEvaluationMoneyMovementCardCustomerPresence $customer_presence;

    public ?InsightsResourcesPaymentEvaluationMoneyMovementCardPaymentType $payment_type;
}
