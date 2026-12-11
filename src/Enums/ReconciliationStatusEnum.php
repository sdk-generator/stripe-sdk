<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * If `completed`, you can use the [Balance Transactions API](https://docs.stripe.com/api/balance_transactions/list#balance_transaction_list-payout) to list all balance transactions that are paid out in this payout.
 *
 * Used by:
 * - payout.Reconciliation_status
 */
enum ReconciliationStatusEnum: string
{
    case Completed = 'completed';
    case InProgress = 'in_progress';
    case NotApplicable = 'not_applicable';
}
