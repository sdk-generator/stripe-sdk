<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Provides the reason for why the refund is pending. Possible values are: `processing`, `insufficient_funds`, or `charge_pending`.
 *
 * Used by:
 * - refund.Pending_reason
 */
enum PendingReasonEnum: string
{
    case ChargePending = 'charge_pending';
    case InsufficientFunds = 'insufficient_funds';
    case Processing = 'processing';
}
