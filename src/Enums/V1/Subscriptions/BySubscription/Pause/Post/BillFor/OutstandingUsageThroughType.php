<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Subscriptions\BySubscription\Pause\Post\BillFor;

enum OutstandingUsageThroughType: string
{
    case None = 'none';
    case Now = 'now';
}
