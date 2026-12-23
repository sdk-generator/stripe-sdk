<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum RequestThreeDSecure: string
{
    case Any = 'any';
    case Automatic = 'automatic';
    case Challenge = 'challenge';
}
