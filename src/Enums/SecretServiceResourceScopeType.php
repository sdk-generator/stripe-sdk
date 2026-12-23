<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum SecretServiceResourceScopeType: string
{
    case Account = 'account';
    case User = 'user';
}
