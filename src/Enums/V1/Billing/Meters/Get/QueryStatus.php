<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Billing\Meters\Get;

enum QueryStatus: string
{
    case Active = 'active';
    case Inactive = 'inactive';
}
