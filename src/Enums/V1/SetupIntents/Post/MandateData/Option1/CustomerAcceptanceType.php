<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\SetupIntents\Post\MandateData\Option1;

enum CustomerAcceptanceType: string
{
    case Offline = 'offline';
    case Online = 'online';
}
