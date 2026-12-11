<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Mode;

/**
 * Whether to cancel subscriptions immediately or at the end of the billing period.
 *
 * Used by:
 * - portal_subscription_cancel.Mode
 * - V1.BillingPortal.Configurations.Post.Features.Subscription_cancel.Mode
 * - V1.BillingPortal.Configurations.ByConfiguration.Post.Features.Subscription_cancel.Mode
 */
enum SubscriptionCancelEnum: string
{
    case AtPeriodEnd = 'at_period_end';
    case Immediately = 'immediately';
}
