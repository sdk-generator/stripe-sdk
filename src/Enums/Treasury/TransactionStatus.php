<?php
declare(strict_types=1);

namespace StripeSDK\Enums\Treasury;

enum TransactionStatus: string
{
    case Open = 'open';
    case Posted = 'posted';
    case VoidModel = 'void';
}
