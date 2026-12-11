<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * The type of credit balance transaction (credit or debit).
 *
 * Used by:
 * - billing.credit_balance_transaction.Type
 */
enum CreditBalanceTransactionEnum: string
{
    case Credit = 'credit';
    case Debit = 'debit';
}
