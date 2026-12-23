<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PostFinancialConnectionsAccountsAccountRefreshBodyFeaturesItem: string
{
    case Balance = 'balance';
    case Ownership = 'ownership';
    case Transactions = 'transactions';
}
