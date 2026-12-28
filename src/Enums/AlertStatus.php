<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum AlertStatus: string
{
    case Active = 'active';
    case Archived = 'archived';
    case Inactive = 'inactive';
}
