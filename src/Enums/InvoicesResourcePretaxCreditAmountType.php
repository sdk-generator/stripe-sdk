<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum InvoicesResourcePretaxCreditAmountType: string
{
    case CreditBalanceTransaction = 'credit_balance_transaction';
    case Discount = 'discount';
}
