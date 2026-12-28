<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PayoutType: string
{
    case BankAccount = 'bank_account';
    case Card = 'card';
}
