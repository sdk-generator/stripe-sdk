<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum FinancialAccountStatus: string
{
    case Closed = 'closed';
    case Open = 'open';
}
