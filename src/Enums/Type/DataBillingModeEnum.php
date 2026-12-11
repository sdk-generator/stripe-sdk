<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * Controls how prorations and invoices for subscriptions are calculated and orchestrated.
 *
 * Used by:
 * - quotes_resource_subscription_data_billing_mode.Type
 * - subscriptions_resource_billing_mode.Type
 * - V1.Checkout.Sessions.Post.Subscription_data.Billing_mode.Type
 * - V1.Invoices.CreatePreview.Post.Schedule_details.Billing_mode.Type
 * - V1.Invoices.CreatePreview.Post.Subscription_details.Billing_mode.Type
 * - V1.Quotes.Post.Subscription_data.Billing_mode.Type
 * - V1.SubscriptionSchedules.Post.Billing_mode.Type
 * - V1.Subscriptions.Post.Billing_mode.Type
 */
enum DataBillingModeEnum: string
{
    case Classic = 'classic';
    case Flexible = 'flexible';
}
