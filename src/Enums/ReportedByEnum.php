<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Indicates who reported the payment.
 *
 * Used by:
 * - payment_attempt_record.Reported_by
 * - payment_record.Reported_by
 */
enum ReportedByEnum: string
{
    case Self_ = 'self';
    case Stripe = 'stripe';
}
