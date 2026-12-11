<?php

declare(strict_types=1);

namespace StripeSDK\Enums\FailureCode;

/**
 * Reason for the failure. A ReceivedCredit might fail because the receiving FinancialAccount is closed or frozen.
 *
 * Used by:
 * - treasury.received_credit.Failure_code
 */
enum ReceivedCreditEnum: string
{
    case AccountClosed = 'account_closed';
    case AccountFrozen = 'account_frozen';
    case InternationalTransaction = 'international_transaction';
    case Other = 'other';
}
