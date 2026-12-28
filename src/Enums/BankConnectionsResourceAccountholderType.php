<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum BankConnectionsResourceAccountholderType: string
{
    case Account = 'account';
    case Customer = 'customer';
}
