<?php
declare(strict_types=1);

namespace StripeSDK\Enums\Billing;

enum AlertStatus: string
{
    case Active = 'active';
    case Archived = 'archived';
    case Inactive = 'inactive';
}
