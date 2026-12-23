<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Status16: string
{
    case Active = 'active';
    case Disconnected = 'disconnected';
    case Inactive = 'inactive';
}
