<?php
declare(strict_types=1);

namespace StripeSDK\Enums\Terminal;

enum ReaderStatus: string
{
    case Offline = 'offline';
    case Online = 'online';
}
