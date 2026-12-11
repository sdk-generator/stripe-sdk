<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * Indicates the type of event attached to the payment evaluation.
 *
 * Used by:
 * - insights_resources_payment_evaluation_event.Type
 */
enum EvaluationEventEnum: string
{
    case DisputeOpened = 'dispute_opened';
    case EarlyFraudWarningReceived = 'early_fraud_warning_received';
    case Refunded = 'refunded';
    case UserInterventionRaised = 'user_intervention_raised';
    case UserInterventionResolved = 'user_intervention_resolved';
}
