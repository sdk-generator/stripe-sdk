<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Interval;

/**
 * The frequency at which a subscription is billed. One of `day`, `week`, `month` or `year`.
 *
 * Used by:
 * - plan.Interval
 * - quotes_resource_recurring.Interval
 * - recurring.Interval
 * - subscription_pending_invoice_item_interval.Interval
 * - subscriptions_resource_billing_schedules_bill_until_duration.Interval
 * - V1.Checkout.Sessions.Post.Line_itemsItem.Price_data.Recurring.Interval
 * - V1.Checkout.Sessions.Post.Payment_method_options.Klarna.SubscriptionsItem.Interval
 * - V1.Checkout.Sessions.Post.Subscription_data.Pending_invoice_item_interval.Interval
 * - V1.Checkout.Sessions.BySession.Post.Line_itemsItem.Price_data.Recurring.Interval
 * - V1.Customers.ByCustomer.Subscriptions.Post.ItemsItem.Price_data.Recurring.Interval
 * - V1.Customers.ByCustomer.Subscriptions.Post.Pending_invoice_item_interval.Interval
 * - V1.Customers.ByCustomer.Subscriptions.BySubscriptionExposedId.Post.ItemsItem.Price_data.Recurring.Interval
 * - and 38 more
 */
enum PlanEnum: string
{
    case Day = 'day';
    case Month = 'month';
    case Week = 'week';
    case Year = 'year';
}
