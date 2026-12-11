<?php

declare(strict_types=1);

namespace StripeSDK\Enums\BillingCycleAnchor;

/**
 * Determines the value to use for the billing cycle anchor on subscription updates. Valid values are `now` or `unchanged`, and the default value is `unchanged`. Setting the value to `now` resets the subscription's billing cycle anchor to the current time (in UTC). For more information, see the billing cycle [documentation](https://docs.stripe.com/billing/subscriptions/billing-cycle).
 *
 * Used by:
 * - portal_subscription_update.Billing_cycle_anchor
 * - subscriptions_resource_trial_settings_end_behavior.Billing_cycle_anchor
 * - V1.BillingPortal.Configurations.Post.Features.Subscription_update.Billing_cycle_anchor
 * - V1.BillingPortal.Configurations.ByConfiguration.Post.Features.Subscription_update.Billing_cycle_anchor
 * - V1.Customers.ByCustomer.Subscriptions.Post.Trial_settings.End_behavior.Billing_cycle_anchor
 * - V1.Customers.ByCustomer.Subscriptions.BySubscriptionExposedId.Post.Billing_cycle_anchor
 * - V1.Customers.ByCustomer.Subscriptions.BySubscriptionExposedId.Post.Trial_settings.End_behavior.Billing_cycle_anchor
 * - V1.Subscriptions.Post.Trial_settings.End_behavior.Billing_cycle_anchor
 * - V1.Subscriptions.BySubscriptionExposedId.Post.Billing_cycle_anchor.Type
 * - V1.Subscriptions.BySubscriptionExposedId.Post.Trial_settings.End_behavior.Billing_cycle_anchor
 * - V1.Subscriptions.BySubscription.Resume.Post.Billing_cycle_anchor.Type
 */
enum SubscriptionUpdateEnum: string
{
    case Now = 'now';
    case Unchanged = 'unchanged';
}
