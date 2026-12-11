<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Status;

/**
 * The status of the transaction.
 *
 * Used by:
 * - financial_connections.transaction.Status
 */
enum ConnectionsTransactionEnum: string
{
    case Pending = 'pending';
    case Posted = 'posted';
    case Void_ = 'void';
}
