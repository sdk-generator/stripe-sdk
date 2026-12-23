<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Treasury\Transactions\Get;

enum QueryStatus: string
{
    case Open = 'open';
    case Posted = 'posted';
    case VoidModel = 'void';
}
