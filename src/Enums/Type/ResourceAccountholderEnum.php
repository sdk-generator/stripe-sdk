<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * Type of account holder that this account belongs to.
 *
 * Used by:
 * - bank_connections_resource_accountholder.Type
 * - V1.FinancialConnections.Sessions.Post.Account_holder.Type
 * - V1.LinkAccountSessions.Post.Account_holder.Type
 */
enum ResourceAccountholderEnum: string
{
    case Account = 'account';
    case Customer = 'customer';
}
