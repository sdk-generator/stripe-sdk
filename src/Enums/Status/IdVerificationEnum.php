<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Status;

/**
 * Verification status, one of `pending`, `verified`, `unverified`, or `unavailable`.
 *
 * Used by:
 * - tax_id_verification.Status
 */
enum IdVerificationEnum: string
{
    case Pending = 'pending';
    case Unavailable = 'unavailable';
    case Unverified = 'unverified';
    case Verified = 'verified';
}
