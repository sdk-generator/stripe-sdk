<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Subscriptions\BySubscription\Pause\Post;

/**
 * bill_for_param
 *
 * Controls what to bill for when pausing the subscription.
 */
final class BillForDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Subscriptions\BySubscription\Pause\Post\BillFor\UsageThroughDTO $outstanding_usage_through;
    public \StripeSDK\DTOs\V1\Subscriptions\BySubscription\Pause\Post\BillFor\TimeFromDTO $unused_time_from;
}
