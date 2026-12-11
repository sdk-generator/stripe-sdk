<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Used by:
 * - financial_connections.account.SubscriptionsItem
 * - V1.FinancialConnections.Accounts.ByAccount.Subscribe.Post.FeaturesItem
 * - V1.FinancialConnections.Accounts.ByAccount.Unsubscribe.Post.FeaturesItem
 */
enum SubscriptionsEnum: string
{
    case Transactions = 'transactions';
}
