<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Apps\Secrets\Delete\Post;

enum ScopeType: string
{
    case Account = 'account';
    case User = 'user';
}
