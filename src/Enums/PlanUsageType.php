<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PlanUsageType: string
{
    case Licensed = 'licensed';
    case Metered = 'metered';
}
