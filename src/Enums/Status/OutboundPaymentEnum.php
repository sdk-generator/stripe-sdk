<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Status;

/**
 * Current status of the OutboundPayment: `processing`, `failed`, `posted`, `returned`, `canceled`. An OutboundPayment is `processing` if it has been created and is pending. The status changes to `posted` once the OutboundPayment has been "confirmed" and funds have left the account, or to `failed` or `canceled`. If an OutboundPayment fails to arrive at its destination, its status will change to `returned`.
 *
 * Used by:
 * - treasury.outbound_payment.Status
 * - treasury.outbound_transfer.Status
 * - V1.Treasury.OutboundPayments.Get.Query.Status
 * - V1.Treasury.OutboundTransfers.Get.Query.Status
 */
enum OutboundPaymentEnum: string
{
    case Canceled = 'canceled';
    case Failed = 'failed';
    case Posted = 'posted';
    case Processing = 'processing';
    case Returned = 'returned';
}
