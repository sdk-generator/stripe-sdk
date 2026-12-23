<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum ValidateLocation2: string
{
    case Auto = 'auto';
    case Deferred = 'deferred';
    case Immediately = 'immediately';
}
