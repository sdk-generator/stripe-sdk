<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Object;

/**
 * String representing the object's type. Objects of the same type share the same value.
 *
 * Used by:
 * - balance_transaction.Object
 */
enum BalanceTransactionEnum: string
{
    case BalanceTransaction = 'balance_transaction';
}
