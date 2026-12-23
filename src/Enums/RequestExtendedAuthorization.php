<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum RequestExtendedAuthorization: string
{
    case IfAvailable = 'if_available';
    case NeverModel = 'never';
}
