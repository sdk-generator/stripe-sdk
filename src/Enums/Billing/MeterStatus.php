<?php
declare(strict_types=1);

namespace StripeSDK\Enums\Billing;

enum MeterStatus: string
{
    case Active = 'active';
    case Inactive = 'inactive';
}
