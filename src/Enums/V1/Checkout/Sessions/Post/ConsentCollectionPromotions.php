<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Checkout\Sessions\Post;

enum ConsentCollectionPromotions: string
{
    case Auto = 'auto';
    case None = 'none';
}
