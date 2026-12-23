<?php
declare(strict_types=1);

namespace StripeSDK\Enums\Issuing;

enum CardholderStatus: string
{
    case Active = 'active';
    case Blocked = 'blocked';
    case Inactive = 'inactive';
}
