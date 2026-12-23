<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum CustomerCreation: string
{
    case Always = 'always';
    case IfRequired = 'if_required';
}
