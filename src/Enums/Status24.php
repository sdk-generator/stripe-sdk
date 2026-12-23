<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Status24: string
{
    case Active = 'active';
    case Blocked = 'blocked';
    case Inactive = 'inactive';
}
