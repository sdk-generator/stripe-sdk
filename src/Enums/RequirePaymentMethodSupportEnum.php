<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Whether the Session should require that linked accounts support payments and retrieve account numbers before completion.
 *
 * Used by:
 * - bank_connections_resource_link_account_session_filters.Require_payment_method_support
 * - V1.FinancialConnections.Sessions.Post.Filters.Require_payment_method_support
 * - V1.LinkAccountSessions.Post.Filters.Require_payment_method_support
 */
enum RequirePaymentMethodSupportEnum: string
{
    case All = 'all';
    case AtLeastOne = 'at_least_one';
    case None = 'none';
}
