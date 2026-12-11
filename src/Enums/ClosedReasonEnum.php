<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * The reason the review was closed, or null if it has not yet been closed. One of `approved`, `refunded`, `refunded_as_fraud`, `disputed`, `redacted`, `canceled`, `payment_never_settled`, or `acknowledged`.
 *
 * Used by:
 * - review.Closed_reason
 */
enum ClosedReasonEnum: string
{
    case Acknowledged = 'acknowledged';
    case Approved = 'approved';
    case Canceled = 'canceled';
    case Disputed = 'disputed';
    case PaymentNeverSettled = 'payment_never_settled';
    case Redacted = 'redacted';
    case Refunded = 'refunded';
    case RefundedAsFraud = 'refunded_as_fraud';
}
