<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\AddInvoiceItems\Item\Period;

enum StartType: string
{
    case MaxItemPeriodStart = 'max_item_period_start';
    case Now = 'now';
    case Timestamp = 'timestamp';
}
