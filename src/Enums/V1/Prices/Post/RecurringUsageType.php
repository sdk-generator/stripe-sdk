<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Prices\Post;

enum RecurringUsageType: string
{
    case Licensed = 'licensed';
    case Metered = 'metered';
}
