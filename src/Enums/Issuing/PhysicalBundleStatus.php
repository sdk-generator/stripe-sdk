<?php
declare(strict_types=1);

namespace StripeSDK\Enums\Issuing;

enum PhysicalBundleStatus: string
{
    case Active = 'active';
    case Inactive = 'inactive';
    case Review = 'review';
}
