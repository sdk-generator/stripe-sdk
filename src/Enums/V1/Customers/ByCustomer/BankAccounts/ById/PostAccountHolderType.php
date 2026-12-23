<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Customers\ByCustomer\BankAccounts\ById;

enum PostAccountHolderType: string
{
    case Company = 'company';
    case Individual = 'individual';
}
