<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostSubscriptionsSubscriptionPauseBodyBillFor extends DTO
{
    public PostSubscriptionsSubscriptionPauseBodyBillForOutstandingUsageThrough $outstanding_usage_through;

    public PostSubscriptionsSubscriptionPauseBodyBillForUnusedTimeFrom $unused_time_from;
}
