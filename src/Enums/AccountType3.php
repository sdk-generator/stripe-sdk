<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum AccountType3: string
{
    case Checking = 'checking';
    case Savings = 'savings';
    case Unknown = 'unknown';
}
