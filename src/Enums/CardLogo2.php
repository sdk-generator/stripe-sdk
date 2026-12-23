<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum CardLogo2: string
{
    case Optional = 'optional';
    case Required = 'required';
    case Unsupported = 'unsupported';
}
