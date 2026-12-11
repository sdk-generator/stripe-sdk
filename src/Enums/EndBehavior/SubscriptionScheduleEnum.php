<?php

declare(strict_types=1);

namespace StripeSDK\Enums\EndBehavior;

/**
 * Behavior of the subscription schedule and underlying subscription when it ends. Possible values are `release` or `cancel` with the default being `release`. `release` will end the subscription schedule and keep the underlying subscription running. `cancel` will end the subscription schedule and cancel the underlying subscription.
 *
 * Used by:
 * - subscription_schedule.End_behavior
 * - V1.SubscriptionSchedules.Post.End_behavior
 * - V1.SubscriptionSchedules.BySchedule.Post.End_behavior
 */
enum SubscriptionScheduleEnum: string
{
    case Cancel = 'cancel';
    case None = 'none';
    case Release = 'release';
    case Renew = 'renew';
}
