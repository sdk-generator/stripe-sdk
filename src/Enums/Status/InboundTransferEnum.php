<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Status;

/**
 * Status of the InboundTransfer: `processing`, `succeeded`, `failed`, and `canceled`. An InboundTransfer is `processing` if it is created and pending. The status changes to `succeeded` once the funds have been "confirmed" and a `transaction` is created and posted. The status changes to `failed` if the transfer fails.
 *
 * Used by:
 * - treasury.inbound_transfer.Status
 * - V1.Treasury.InboundTransfers.Get.Query.Status
 */
enum InboundTransferEnum: string
{
    case Canceled = 'canceled';
    case Failed = 'failed';
    case Processing = 'processing';
    case Succeeded = 'succeeded';
}
