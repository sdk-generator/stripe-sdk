<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Channel;

/**
 * The method by which the fraud challenge was delivered to the cardholder.
 *
 * Used by:
 * - issuing_authorization_fraud_challenge.Channel
 */
enum FraudChallengeEnum: string
{
    case Sms = 'sms';
}
