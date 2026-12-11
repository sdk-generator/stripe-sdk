<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Status;

/**
 * The status of the last refresh attempt.
 *
 * Used by:
 * - bank_connections_resource_balance_refresh.Status
 * - bank_connections_resource_ownership_refresh.Status
 * - bank_connections_resource_transaction_refresh.Status
 * - charge.Status
 */
enum BalanceRefreshEnum: string
{
    case Failed = 'failed';
    case Pending = 'pending';
    case Succeeded = 'succeeded';
}
