<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Checkout\Sessions\Post;

enum SubscriptionDataProrationBehavior: string
{
    case CreateProrations = 'create_prorations';
    case None = 'none';
}
