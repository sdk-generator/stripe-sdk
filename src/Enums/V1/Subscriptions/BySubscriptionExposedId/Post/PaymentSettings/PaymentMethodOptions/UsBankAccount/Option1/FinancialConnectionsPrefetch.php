<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Subscriptions\BySubscriptionExposedId\Post\PaymentSettings\PaymentMethodOptions\UsBankAccount\Option1;

enum FinancialConnectionsPrefetch: string
{
    case Balances = 'balances';
    case Ownership = 'ownership';
    case Transactions = 'transactions';
}
