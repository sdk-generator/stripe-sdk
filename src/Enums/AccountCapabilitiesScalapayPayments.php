<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum AccountCapabilitiesScalapayPayments: string
{
    case Active = 'active';
    case Inactive = 'inactive';
    case Pending = 'pending';
}
