<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum TransactionType: string
{
    case Business = 'business';
    case Personal = 'personal';
}
