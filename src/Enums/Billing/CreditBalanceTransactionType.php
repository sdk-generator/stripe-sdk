<?php
declare(strict_types=1);

namespace StripeSDK\Enums\Billing;

enum CreditBalanceTransactionType: string
{
    case Credit = 'credit';
    case Debit = 'debit';
}
