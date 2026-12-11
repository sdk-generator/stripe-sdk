<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Reason;

/**
 * The reason for the refund.
 *
 * Used by:
 * - terminal_reader_reader_resource_refund_payment_action.Reason
 * - V1.Charges.ByCharge.Refund.Post.Reason
 * - V1.Charges.ByCharge.Refunds.Post.Reason
 * - V1.Refunds.Post.Reason
 */
enum PaymentActionEnum: string
{
    case Duplicate = 'duplicate';
    case Fraudulent = 'fraudulent';
    case RequestedByCustomer = 'requested_by_customer';
}
