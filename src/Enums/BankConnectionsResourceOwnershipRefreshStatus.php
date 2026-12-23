<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum BankConnectionsResourceOwnershipRefreshStatus: string
{
    case Failed = 'failed';
    case Pending = 'pending';
    case Succeeded = 'succeeded';
}
