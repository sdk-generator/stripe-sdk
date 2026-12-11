<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Outcome;

/**
 * Result of the intervention if it has been completed.
 *
 * Used by:
 * - insights_resources_payment_evaluation_user_intervention_resolved.Outcome
 */
enum InterventionResolvedEnum: string
{
    case Abandoned = 'abandoned';
    case Failed = 'failed';
    case Passed = 'passed';
}
