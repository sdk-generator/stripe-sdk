<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum TokenNetwork: string
{
    case Mastercard = 'mastercard';
    case Visa = 'visa';
}
