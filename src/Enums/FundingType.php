<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum FundingType: string
{
    case BankTransfer = 'bank_transfer';
}
