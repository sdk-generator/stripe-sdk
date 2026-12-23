<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Funding2: string
{
    case Credit = 'credit';
    case Debit = 'debit';
    case Prepaid = 'prepaid';
    case Unknown = 'unknown';
}
