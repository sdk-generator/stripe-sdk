<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Network2: string
{
    case Maestro = 'maestro';
    case Mastercard = 'mastercard';
    case Visa = 'visa';
}
