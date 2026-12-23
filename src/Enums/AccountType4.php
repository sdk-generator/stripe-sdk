<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum AccountType4: string
{
    case Checking = 'checking';
    case Futsu = 'futsu';
    case Savings = 'savings';
    case Toza = 'toza';
}
