<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\CustomerBalance;

enum Option1FundingType: string
{
    case BankTransfer = 'bank_transfer';
}
