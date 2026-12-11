<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Outcome;

/**
 * The outcome of the reported refund.
 *
 * Used by:
 * - V1.PaymentRecords.ById.ReportRefund.Post.Outcome
 */
enum ReportRefundEnum: string
{
    case Refunded = 'refunded';
}
