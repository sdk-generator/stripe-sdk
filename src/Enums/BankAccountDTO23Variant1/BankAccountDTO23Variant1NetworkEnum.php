<?php

declare(strict_types=1);

namespace StripeSDK\Enums\BankAccountDTO23Variant1;

enum BankAccountDTO23Variant1NetworkEnum: string
{
    case Ach = 'ach';
    case UsDomesticWire = 'us_domestic_wire';
}
