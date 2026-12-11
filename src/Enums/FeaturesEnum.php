<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Used by:
 * - V1.FinancialConnections.Accounts.ByAccount.Refresh.Post.FeaturesItem
 * - V1.LinkedAccounts.ByAccount.Refresh.Post.FeaturesItem
 */
enum FeaturesEnum: string
{
    case Balance = 'balance';
    case Ownership = 'ownership';
    case Transactions = 'transactions';
}
