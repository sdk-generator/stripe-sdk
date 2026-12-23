<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\LinkedAccounts\ByAccount\Refresh;

enum PostFeatures: string
{
    case Balance = 'balance';
    case Ownership = 'ownership';
    case Transactions = 'transactions';
}
