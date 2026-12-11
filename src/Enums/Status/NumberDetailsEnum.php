<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Status;

/**
 * Whether the account number is currently active and usable for transactions.
 *
 * Used by:
 * - bank_connections_resource_account_number_details.Status
 */
enum NumberDetailsEnum: string
{
    case Deactivated = 'deactivated';
    case Expired = 'expired';
    case Pending = 'pending';
    case Transactable = 'transactable';
}
