<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum AvailablePayoutMethods: string
{
    case Instant = 'instant';
    case Standard = 'standard';
}
