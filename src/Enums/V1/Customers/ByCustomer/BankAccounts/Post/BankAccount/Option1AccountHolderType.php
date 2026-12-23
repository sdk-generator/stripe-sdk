<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Customers\ByCustomer\BankAccounts\Post\BankAccount;

enum Option1AccountHolderType: string
{
    case Company = 'company';
    case Individual = 'individual';
}
