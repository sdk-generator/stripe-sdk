<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\UsBankAccount\Option1;

enum NetworksRequested: string
{
    case Ach = 'ach';
    case UsDomesticWire = 'us_domestic_wire';
}
