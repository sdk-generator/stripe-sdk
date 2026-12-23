<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Subscriptions\BySubscriptionExposedId\Post\BillingSchedules\Item;

enum BillUntilType: string
{
    case Duration = 'duration';
    case Timestamp = 'timestamp';
}
