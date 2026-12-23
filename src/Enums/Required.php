<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Required: string
{
    case IfSupported = 'if_supported';
    case NeverModel = 'never';
}
