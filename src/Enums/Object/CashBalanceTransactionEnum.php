<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Object;

/**
 * String representing the object's type. Objects of the same type share the same value.
 *
 * Used by:
 * - customer_cash_balance_transaction.Object
 */
enum CashBalanceTransactionEnum: string
{
    case CustomerCashBalanceTransaction = 'customer_cash_balance_transaction';
}
