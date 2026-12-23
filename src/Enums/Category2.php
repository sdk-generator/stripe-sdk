<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Category2: string
{
    case Cash = 'cash';
    case Credit = 'credit';
    case Investment = 'investment';
    case Other = 'other';
}
