<?php
declare(strict_types=1);

namespace StripeSDK\Enums\FinancialConnections;

enum TransactionStatus: string
{
    case Pending = 'pending';
    case Posted = 'posted';
    case VoidModel = 'void';
}
