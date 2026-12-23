<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum RequestIncrementalAuthorization: string
{
    case IfAvailable = 'if_available';
    case NeverModel = 'never';
}
