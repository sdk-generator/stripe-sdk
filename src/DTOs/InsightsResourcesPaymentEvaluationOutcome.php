<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type32;

final class InsightsResourcesPaymentEvaluationOutcome extends DTO
{
    public InsightsResourcesPaymentEvaluationMerchantBlocked $merchant_blocked;

    #[Length(max: 5000)]
    public string $payment_intent_id;

    public InsightsResourcesPaymentEvaluationRejected $rejected;

    public InsightsResourcesPaymentEvaluationSucceeded $succeeded;

    #[Required]
    public Type32 $type;
}
