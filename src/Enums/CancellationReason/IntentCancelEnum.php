<?php

declare(strict_types=1);

namespace StripeSDK\Enums\CancellationReason;

/**
 * Reason for canceling this PaymentIntent. Possible values are: `duplicate`, `fraudulent`, `requested_by_customer`, or `abandoned`
 *
 * Used by:
 * - V1.PaymentIntents.ByIntent.Cancel.Post.Cancellation_reason
 */
enum IntentCancelEnum: string
{
    case Abandoned = 'abandoned';
    case Duplicate = 'duplicate';
    case Fraudulent = 'fraudulent';
    case RequestedByCustomer = 'requested_by_customer';
}
