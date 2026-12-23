<?php
declare(strict_types=1);

namespace StripeSDK\Enums\Treasury;

enum FinancialAccountStatus: string
{
    case Closed = 'closed';
    case Open = 'open';
}
