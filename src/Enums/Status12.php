<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Status12: string
{
    case Issued = 'issued';
    case VoidModel = 'void';
}
