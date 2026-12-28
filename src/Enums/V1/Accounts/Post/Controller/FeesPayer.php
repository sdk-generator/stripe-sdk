<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Accounts\Post\Controller;

enum FeesPayer: string
{
    case Account = 'account';
    case Application = 'application';
}
