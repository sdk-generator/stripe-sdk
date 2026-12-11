<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Restricts all inbound money movement.
 *
 * Used by:
 * - treasury_financial_accounts_resource_platform_restrictions.Inbound_flows
 * - treasury_financial_accounts_resource_platform_restrictions.Outbound_flows
 * - V1.Treasury.FinancialAccounts.Post.Platform_restrictions.Inbound_flows
 * - V1.Treasury.FinancialAccounts.Post.Platform_restrictions.Outbound_flows
 * - V1.Treasury.FinancialAccounts.ByFinancialAccount.Post.Platform_restrictions.Inbound_flows
 * - V1.Treasury.FinancialAccounts.ByFinancialAccount.Post.Platform_restrictions.Outbound_flows
 */
enum InboundFlowsEnum: string
{
    case Restricted = 'restricted';
    case Unrestricted = 'unrestricted';
}
