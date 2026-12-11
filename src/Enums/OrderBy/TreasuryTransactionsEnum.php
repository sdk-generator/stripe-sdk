<?php

declare(strict_types=1);

namespace StripeSDK\Enums\OrderBy;

/**
 * Used by:
 * - V1.Treasury.Transactions.Get.Query.Order_by
 */
enum TreasuryTransactionsEnum: string
{
    case Created = 'created';
    case PostedAt = 'posted_at';
}
