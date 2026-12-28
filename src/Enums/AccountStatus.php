<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum AccountStatus: string
{
    case Active = 'active';
    case Disconnected = 'disconnected';
    case Inactive = 'inactive';
}
