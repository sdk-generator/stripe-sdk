<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum ValidateLocation: string
{
    case Deferred = 'deferred';
    case Immediately = 'immediately';
}
