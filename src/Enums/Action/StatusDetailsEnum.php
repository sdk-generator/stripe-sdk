<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Action;

/**
 * The action (if any) to proactively relink the Account.
 *
 * Used by:
 * - bank_connections_resource_account_status_details_api_resource_active_status_details.Action
 */
enum StatusDetailsEnum: string
{
    case None = 'none';
    case RelinkRequired = 'relink_required';
}
