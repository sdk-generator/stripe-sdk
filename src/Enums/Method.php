<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Method: string
{
    case Instant = 'instant';
    case Standard = 'standard';
}
