<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Status6: string
{
    case Active = 'active';
    case Archived = 'archived';
    case Inactive = 'inactive';
}
