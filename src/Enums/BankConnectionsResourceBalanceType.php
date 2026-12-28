<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum BankConnectionsResourceBalanceType: string
{
    case Cash = 'cash';
    case Credit = 'credit';
}
