<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Plans;

enum PostBillingScheme: string
{
    case PerUnit = 'per_unit';
    case Tiered = 'tiered';
}
