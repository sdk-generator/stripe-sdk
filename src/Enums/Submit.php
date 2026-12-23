<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Submit: string
{
    case Always = 'always';
    case IfFingerprintingNotSupported = 'if_fingerprinting_not_supported';
    case NeverModel = 'never';
}
