<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Status;

/**
 * Status of this FinancialAccount.
 *
 * Used by:
 * - treasury.financial_account.Status
 * - V1.Treasury.FinancialAccounts.Get.Query.Status
 */
enum FinancialAccountEnum: string
{
    case Closed = 'closed';
    case Open = 'open';
}
