<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Invoices\Post;

enum IssuerType: string
{
    case Account = 'account';
    case SelfModel = 'self';
}
