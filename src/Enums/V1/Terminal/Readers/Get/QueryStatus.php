<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Terminal\Readers\Get;

enum QueryStatus: string
{
    case Offline = 'offline';
    case Online = 'online';
}
