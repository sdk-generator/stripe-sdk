<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Status;

/**
 * Status of the Transaction.
 *
 * Used by:
 * - treasury.transaction.Status
 * - V1.Treasury.Transactions.Get.Query.Status
 */
enum TreasuryTransactionEnum: string
{
    case Open = 'open';
    case Posted = 'posted';
    case Void_ = 'void';
}
