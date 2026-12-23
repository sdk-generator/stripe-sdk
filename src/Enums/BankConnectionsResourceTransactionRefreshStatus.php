<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum BankConnectionsResourceTransactionRefreshStatus: string
{
    case Failed = 'failed';
    case Pending = 'pending';
    case Succeeded = 'succeeded';
}
