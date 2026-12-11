<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Status;

/**
 * The status of the fraud challenge.
 *
 * Used by:
 * - issuing_authorization_fraud_challenge.Status
 */
enum FraudChallengeEnum: string
{
    case Expired = 'expired';
    case Pending = 'pending';
    case Rejected = 'rejected';
    case Undeliverable = 'undeliverable';
    case Verified = 'verified';
}
