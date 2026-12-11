<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Outcome;

/**
 * The outcome of the reported payment.
 *
 * Used by:
 * - V1.PaymentRecords.ReportPayment.Post.Outcome
 * - V1.PaymentRecords.ById.ReportPaymentAttempt.Post.Outcome
 */
enum ReportPaymentEnum: string
{
    case Canceled = 'canceled';
    case Failed = 'failed';
    case Guaranteed = 'guaranteed';
}
