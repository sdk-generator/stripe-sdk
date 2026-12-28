<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PhysicalBundleStatus: string
{
    case Active = 'active';
    case Inactive = 'inactive';
    case Review = 'review';
}
