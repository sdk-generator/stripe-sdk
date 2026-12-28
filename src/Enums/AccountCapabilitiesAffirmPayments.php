<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum AccountCapabilitiesAffirmPayments: string
{
    case Active = 'active';
    case Inactive = 'inactive';
    case Pending = 'pending';
}
