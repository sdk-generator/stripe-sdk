<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\LinkAccountSessions;

enum PostPermissions: string
{
    case Balances = 'balances';
    case Ownership = 'ownership';
    case PaymentMethod = 'payment_method';
    case Transactions = 'transactions';
}
