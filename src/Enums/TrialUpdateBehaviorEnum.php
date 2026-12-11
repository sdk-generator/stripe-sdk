<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Determines how handle updates to trialing subscriptions. Valid values are `end_trial` and `continue_trial`. Defaults to a value of `end_trial` if you don't set it during creation.
 *
 * Used by:
 * - portal_subscription_update.Trial_update_behavior
 * - V1.BillingPortal.Configurations.Post.Features.Subscription_update.Trial_update_behavior
 * - V1.BillingPortal.Configurations.ByConfiguration.Post.Features.Subscription_update.Trial_update_behavior
 */
enum TrialUpdateBehaviorEnum: string
{
    case ContinueTrial = 'continue_trial';
    case EndTrial = 'end_trial';
}
