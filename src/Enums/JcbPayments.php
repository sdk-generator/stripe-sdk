<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum JcbPayments: string
{
    case Active = 'active';
    case Inactive = 'inactive';
    case Pending = 'pending';
}
