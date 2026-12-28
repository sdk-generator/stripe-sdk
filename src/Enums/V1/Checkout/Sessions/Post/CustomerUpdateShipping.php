<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Checkout\Sessions\Post;

enum CustomerUpdateShipping: string
{
    case Auto = 'auto';
    case NeverModel = 'never';
}
