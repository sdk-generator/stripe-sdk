<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum ReaderStatus: string
{
    case Offline = 'offline';
    case Online = 'online';
}
