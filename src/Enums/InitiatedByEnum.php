<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Indicates whether the top-up was initiated by Stripe or by the user.
 *
 * Used by:
 * - topup.Initiated_by
 */
enum InitiatedByEnum: string
{
    case Stripe = 'stripe';
    case User = 'user';
}
