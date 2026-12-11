<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Status;

/**
 * The status of the link to the account.
 *
 * Used by:
 * - financial_connections.account.Status
 */
enum ConnectionsAccountEnum: string
{
    case Active = 'active';
    case Disconnected = 'disconnected';
    case Inactive = 'inactive';
}
