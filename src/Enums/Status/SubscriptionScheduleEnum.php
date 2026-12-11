<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Status;

/**
 * The present status of the subscription schedule. Possible values are `not_started`, `active`, `completed`, `released`, and `canceled`. You can read more about the different states in our [behavior guide](https://docs.stripe.com/billing/subscriptions/subscription-schedules).
 *
 * Used by:
 * - subscription_schedule.Status
 */
enum SubscriptionScheduleEnum: string
{
    case Active = 'active';
    case Canceled = 'canceled';
    case Completed = 'completed';
    case NotStarted = 'not_started';
    case Released = 'released';
}
