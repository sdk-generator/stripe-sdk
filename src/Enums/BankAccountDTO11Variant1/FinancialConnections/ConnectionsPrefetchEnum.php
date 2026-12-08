<?php

declare(strict_types=1);

namespace StripeSDK\Enums\BankAccountDTO11Variant1\FinancialConnections;

enum ConnectionsPrefetchEnum: string
{
    case Balances = 'balances';
    case Ownership = 'ownership';
    case Transactions = 'transactions';
}
