<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum AccountCapabilitiesPaynowPayments: string
{
    case Active = 'active';
    case Inactive = 'inactive';
    case Pending = 'pending';
}
