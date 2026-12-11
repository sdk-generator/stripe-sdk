<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Probability that this transaction can be disputed in the event of fraud. Assessed by comparing the characteristics of the authorization to card network rules.
 *
 * Used by:
 * - V1.TestHelpers.Issuing.Authorizations.Post.Fraud_disputability_likelihood
 */
enum FraudDisputabilityLikelihoodEnum: string
{
    case Neutral = 'neutral';
    case Unknown = 'unknown';
    case VeryLikely = 'very_likely';
    case VeryUnlikely = 'very_unlikely';
}
