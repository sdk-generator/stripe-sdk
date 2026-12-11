<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * If `reversal`, this transaction reverses an earlier transaction.
 *
 * Used by:
 * - tax.transaction.Type
 * - tax.transaction_line_item.Type
 */
enum TaxTransactionEnum: string
{
    case Reversal = 'reversal';
    case Transaction = 'transaction';
}
