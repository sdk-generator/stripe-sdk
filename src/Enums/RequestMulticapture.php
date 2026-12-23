<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum RequestMulticapture: string
{
    case IfAvailable = 'if_available';
    case NeverModel = 'never';
}
