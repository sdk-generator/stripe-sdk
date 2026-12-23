<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\BillingPortal\Configurations\ByConfiguration\Post\Features;

enum SubscriptionUpdateBillingCycleAnchor: string
{
    case Now = 'now';
    case Unchanged = 'unchanged';
}
