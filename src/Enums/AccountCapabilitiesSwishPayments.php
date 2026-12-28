<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum AccountCapabilitiesSwishPayments: string
{
    case Active = 'active';
    case Inactive = 'inactive';
    case Pending = 'pending';
}
