<?php

declare(strict_types=1);

namespace StripeSDK\Enums\BankAccountDTO14Variant1\FinancialConnections;

enum ConnectionsPermissionsEnum: string
{
    case Balances = 'balances';
    case Ownership = 'ownership';
    case PaymentMethod = 'payment_method';
    case Transactions = 'transactions';
}
