<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum CheckoutFinancialConnectionsPaymentMethodOptionsPrefetchItem: string
{
    case Balances = 'balances';
    case Ownership = 'ownership';
    case Transactions = 'transactions';
}
