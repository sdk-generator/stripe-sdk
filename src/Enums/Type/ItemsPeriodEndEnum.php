<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * Used by:
 * - V1.Customers.ByCustomer.Subscriptions.Post.Add_invoice_itemsItem.Period.End.Type
 * - V1.Customers.ByCustomer.Subscriptions.BySubscriptionExposedId.Post.Add_invoice_itemsItem.Period.End.Type
 * - V1.Subscriptions.Post.Add_invoice_itemsItem.Period.End.Type
 * - V1.Subscriptions.BySubscriptionExposedId.Post.Add_invoice_itemsItem.Period.End.Type
 */
enum ItemsPeriodEndEnum: string
{
    case MinItemPeriodEnd = 'min_item_period_end';
    case Timestamp = 'timestamp';
}
