<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Radar\PaymentEvaluations\Post\PaymentDetails\MoneyMovementDetails;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    InsightsResourcesPaymentEvaluationMoneyMovementCardCustomerPresence,
    InsightsResourcesPaymentEvaluationMoneyMovementCardPaymentType
};

final class Card extends DTO
{
    public InsightsResourcesPaymentEvaluationMoneyMovementCardCustomerPresence $customer_presence;

    public InsightsResourcesPaymentEvaluationMoneyMovementCardPaymentType $payment_type;
}
