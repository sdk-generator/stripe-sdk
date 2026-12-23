<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum BankConnectionsResourceBalanceRefreshStatus: string
{
    case Failed = 'failed';
    case Pending = 'pending';
    case Succeeded = 'succeeded';
}
