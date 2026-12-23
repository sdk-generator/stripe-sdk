<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum ScalapayPayments: string
{
    case Active = 'active';
    case Inactive = 'inactive';
    case Pending = 'pending';
}
