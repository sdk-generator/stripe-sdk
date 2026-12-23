<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\SubscriptionSchedules\Post;

enum BillingModeType: string
{
    case Classic = 'classic';
    case Flexible = 'flexible';
}
