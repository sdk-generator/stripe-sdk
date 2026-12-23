<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\LinkAccountSessions\Post;

enum AccountHolderType: string
{
    case Account = 'account';
    case Customer = 'customer';
}
