<?php

declare(strict_types=1);

namespace StripeSDK\Enums\CancellationReason;

/**
 * Reason for cancellation of this SetupIntent, one of `abandoned`, `requested_by_customer`, or `duplicate`.
 *
 * Used by:
 * - setup_intent.Cancellation_reason
 * - V1.SetupIntents.ByIntent.Cancel.Post.Cancellation_reason
 */
enum SetupIntentEnum: string
{
    case Abandoned = 'abandoned';
    case Duplicate = 'duplicate';
    case RequestedByCustomer = 'requested_by_customer';
}
