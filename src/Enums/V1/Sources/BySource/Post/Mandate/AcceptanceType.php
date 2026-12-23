<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Sources\BySource\Post\Mandate;

enum AcceptanceType: string
{
    case Offline = 'offline';
    case Online = 'online';
}
