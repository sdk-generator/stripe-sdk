<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\ThreeDSecure\Authentications\Post\FutureUsage\Recurring;

enum ExpiryType: string
{
    case Date = 'date';
    case NeverModel = 'never';
}
