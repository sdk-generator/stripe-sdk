<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Subscriptions\BySubscription\Pause\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Subscriptions\BySubscription\Pause\Post\BillFor\{OutstandingUsageThrough, UnusedTimeFrom};

final class BillFor extends DTO
{
    public OutstandingUsageThrough $outstanding_usage_through;

    public UnusedTimeFrom $unused_time_from;
}
