<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * If the challenge is not deliverable, the reason why.
 *
 * Used by:
 * - issuing_authorization_fraud_challenge.Undeliverable_reason
 */
enum UndeliverableReasonEnum: string
{
    case NoPhoneNumber = 'no_phone_number';
    case UnsupportedPhoneNumber = 'unsupported_phone_number';
}
