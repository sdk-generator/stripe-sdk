<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\TestHelpers\Issuing\Settlements;

enum PostNetwork: string
{
    case Maestro = 'maestro';
    case Visa = 'visa';
}
