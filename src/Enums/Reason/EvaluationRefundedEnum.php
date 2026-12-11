<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Reason;

/**
 * Indicates the reason for the refund.
 *
 * Used by:
 * - insights_resources_payment_evaluation_refunded.Reason
 */
enum EvaluationRefundedEnum: string
{
    case Duplicate = 'duplicate';
    case Fraudulent = 'fraudulent';
    case Other = 'other';
    case RequestedByCustomer = 'requested_by_customer';
}
