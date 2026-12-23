<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Network: string
{
    case Ach = 'ach';
    case DomesticWireUs = 'domestic_wire_us';
    case Swift = 'swift';
}
