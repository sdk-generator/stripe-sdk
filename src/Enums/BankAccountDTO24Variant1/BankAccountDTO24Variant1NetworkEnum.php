<?php

declare(strict_types=1);

namespace StripeSDK\Enums\BankAccountDTO24Variant1;

enum BankAccountDTO24Variant1NetworkEnum: string
{
    case Ach = 'ach';
    case UsDomesticWire = 'us_domestic_wire';
}
