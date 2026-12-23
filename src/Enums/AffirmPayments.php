<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum AffirmPayments: string
{
    case Active = 'active';
    case Inactive = 'inactive';
    case Pending = 'pending';
}
