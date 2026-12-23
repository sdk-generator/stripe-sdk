<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Issuing\PhysicalBundles\Get;

enum QueryStatus: string
{
    case Active = 'active';
    case Inactive = 'inactive';
    case Review = 'review';
}
