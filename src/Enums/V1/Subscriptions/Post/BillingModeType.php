<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Subscriptions\Post;

enum BillingModeType: string
{
    case Classic = 'classic';
    case Flexible = 'flexible';
}
