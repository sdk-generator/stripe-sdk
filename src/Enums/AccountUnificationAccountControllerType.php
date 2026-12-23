<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum AccountUnificationAccountControllerType: string
{
    case Account = 'account';
    case Application = 'application';
}
