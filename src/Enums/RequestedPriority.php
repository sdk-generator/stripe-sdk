<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum RequestedPriority: string
{
    case Domestic = 'domestic';
    case International = 'international';
}
