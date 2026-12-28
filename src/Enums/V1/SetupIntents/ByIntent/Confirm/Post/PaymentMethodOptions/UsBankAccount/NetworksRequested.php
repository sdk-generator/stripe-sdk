<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions\UsBankAccount;

enum NetworksRequested: string
{
    case Ach = 'ach';
    case UsDomesticWire = 'us_domestic_wire';
}
