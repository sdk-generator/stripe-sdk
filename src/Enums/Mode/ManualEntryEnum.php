<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Mode;

/**
 * Controls how manual entry of bank account details is presented to the user.
 *
 * Used by:
 * - bank_connections_resource_link_account_session_manual_entry.Mode
 * - V1.FinancialConnections.Sessions.Post.Manual_entry.Mode
 * - V1.LinkAccountSessions.Post.Manual_entry.Mode
 */
enum ManualEntryEnum: string
{
    case Automatic = 'automatic';
    case Disabled = 'disabled';
}
