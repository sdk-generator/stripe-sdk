<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Controls how invoices and invoice items display proration amounts and discount amounts.
 *
 * Used by:
 * - subscriptions_resource_billing_mode_flexible.Proration_discounts
 * - V1.Checkout.Sessions.Post.Subscription_data.Billing_mode.Flexible.Proration_discounts
 * - V1.Invoices.CreatePreview.Post.Schedule_details.Billing_mode.Flexible.Proration_discounts
 * - V1.Invoices.CreatePreview.Post.Subscription_details.Billing_mode.Flexible.Proration_discounts
 * - V1.Quotes.Post.Subscription_data.Billing_mode.Flexible.Proration_discounts
 * - V1.SubscriptionSchedules.Post.Billing_mode.Flexible.Proration_discounts
 * - V1.Subscriptions.Post.Billing_mode.Flexible.Proration_discounts
 * - V1.Subscriptions.BySubscription.Migrate.Post.Billing_mode.Flexible.Proration_discounts
 */
enum ProrationDiscountsEnum: string
{
    case Included = 'included';
    case Itemized = 'itemized';
}
