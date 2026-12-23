<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum AccountType2: string
{
    case Checking = 'checking';
    case Credit = 'credit';
    case Prepaid = 'prepaid';
    case Unknown = 'unknown';
}
