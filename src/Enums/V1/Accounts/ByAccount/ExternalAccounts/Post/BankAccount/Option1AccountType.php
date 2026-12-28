<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Accounts\ByAccount\ExternalAccounts\Post\BankAccount;

enum Option1AccountType: string
{
    case Checking = 'checking';
    case Futsu = 'futsu';
    case Savings = 'savings';
    case Toza = 'toza';
}
