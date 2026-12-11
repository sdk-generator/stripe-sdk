<?php

declare(strict_types=1);

namespace StripeSDK\Enums\FailureCode;

/**
 * Reason for the failure. A ReceivedDebit might fail because the FinancialAccount doesn't have sufficient funds, is closed, or is frozen.
 *
 * Used by:
 * - treasury.received_debit.Failure_code
 */
enum ReceivedDebitEnum: string
{
    case AccountClosed = 'account_closed';
    case AccountFrozen = 'account_frozen';
    case InsufficientFunds = 'insufficient_funds';
    case InternationalTransaction = 'international_transaction';
    case Other = 'other';
}
