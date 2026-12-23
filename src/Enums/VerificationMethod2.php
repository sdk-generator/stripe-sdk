<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum VerificationMethod2: string
{
    case Automatic = 'automatic';
    case Instant = 'instant';
}
