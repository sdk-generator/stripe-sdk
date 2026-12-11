<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Risk level of this signal, based on the score.
 *
 * Used by:
 * - insights_resources_payment_evaluation_signal_v2.Risk_level
 * - V1.TestHelpers.Issuing.Authorizations.Post.Risk_assessment.Card_testing_risk.Level
 * - V1.TestHelpers.Issuing.Authorizations.Post.Risk_assessment.Fraud_risk.Level
 * - V1.TestHelpers.Issuing.Authorizations.Post.Risk_assessment.Merchant_dispute_risk.Level
 */
enum RiskLevelEnum: string
{
    case Elevated = 'elevated';
    case Highest = 'highest';
    case Low = 'low';
    case Normal = 'normal';
    case NotAssessed = 'not_assessed';
    case Unknown = 'unknown';
}
