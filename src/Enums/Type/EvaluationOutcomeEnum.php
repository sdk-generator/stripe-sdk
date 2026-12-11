<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * Indicates the outcome of the payment evaluation.
 *
 * Used by:
 * - insights_resources_payment_evaluation_outcome.Type
 */
enum EvaluationOutcomeEnum: string
{
    case Failed = 'failed';
    case MerchantBlocked = 'merchant_blocked';
    case Rejected = 'rejected';
    case Rerouted = 'rerouted';
    case Succeeded = 'succeeded';
}
