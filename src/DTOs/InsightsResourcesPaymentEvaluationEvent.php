<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\InsightsResourcesPaymentEvaluationEventType;

final class InsightsResourcesPaymentEvaluationEvent extends DTO
{
    public InsightsResourcesPaymentEvaluationDisputeOpened $dispute_opened;

    public InsightsResourcesPaymentEvaluationEarlyFraudWarningReceived $early_fraud_warning_received;

    #[Required]
    public int $occurred_at;

    public InsightsResourcesPaymentEvaluationRefunded $refunded;

    #[Required]
    public InsightsResourcesPaymentEvaluationEventType $type;

    public InsightsResourcesPaymentEvaluationUserInterventionRaised $user_intervention_raised;

    public InsightsResourcesPaymentEvaluationUserInterventionResolved $user_intervention_resolved;
}
