<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum BillingScheme: string
{
    case PerUnit = 'per_unit';
    case Tiered = 'tiered';
}
