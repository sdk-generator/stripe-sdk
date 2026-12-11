<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Object;

/**
 * String representing the object's type. Objects of the same type share the same value.
 *
 * Used by:
 * - treasury.transaction_entry.Object
 */
enum TransactionEntryEnum: string
{
    case TreasurytransactionEntry = 'treasury.transaction_entry';
}
