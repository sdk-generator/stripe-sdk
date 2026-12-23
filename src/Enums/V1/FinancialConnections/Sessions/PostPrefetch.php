<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\FinancialConnections\Sessions;

enum PostPrefetch: string
{
    case Balances = 'balances';
    case Ownership = 'ownership';
    case Transactions = 'transactions';
}
