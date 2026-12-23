<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\AddInvoiceItems\Item\Period;

enum EndType: string
{
    case MinItemPeriodEnd = 'min_item_period_end';
    case Timestamp = 'timestamp';
}
