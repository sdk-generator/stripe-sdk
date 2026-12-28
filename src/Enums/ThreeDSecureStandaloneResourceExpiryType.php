<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum ThreeDSecureStandaloneResourceExpiryType: string
{
    case Date = 'date';
    case NeverModel = 'never';
}
