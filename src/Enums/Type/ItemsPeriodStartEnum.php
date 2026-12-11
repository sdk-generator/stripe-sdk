<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * Used by:
 * - V1.Customers.ByCustomer.Subscriptions.Post.Add_invoice_itemsItem.Period.Start.Type
 * - V1.Customers.ByCustomer.Subscriptions.BySubscriptionExposedId.Post.Add_invoice_itemsItem.Period.Start.Type
 * - V1.Subscriptions.Post.Add_invoice_itemsItem.Period.Start.Type
 * - V1.Subscriptions.BySubscriptionExposedId.Post.Add_invoice_itemsItem.Period.Start.Type
 */
enum ItemsPeriodStartEnum: string
{
    case MaxItemPeriodStart = 'max_item_period_start';
    case Now = 'now';
    case Timestamp = 'timestamp';
}
