<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Plans;

enum PostUsageType: string
{
    case Licensed = 'licensed';
    case Metered = 'metered';
}
