<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Treasury\OutboundTransfers\Post\DestinationPaymentMethodOptions\UsBankAccount;

enum Option1Network: string
{
    case Ach = 'ach';
    case UsDomesticWire = 'us_domestic_wire';
}
