<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum ConnectAccountReferenceType: string
{
    case Account = 'account';
    case SelfModel = 'self';
}
