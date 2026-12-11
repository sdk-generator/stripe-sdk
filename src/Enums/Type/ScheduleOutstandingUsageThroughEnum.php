<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * The type of outstanding usage billing behavior.
 *
 * Used by:
 * - subscription_schedules_resource_pause_schedule_outstanding_usage_through.Type
 * - V1.SubscriptionSchedules.Post.Pause_schedulesItem.Pause.Settings.Bill_for.Outstanding_usage_through.Type
 * - V1.SubscriptionSchedules.BySchedule.Post.Pause_schedulesItem.Pause.Settings.Bill_for.Outstanding_usage_through.Type
 */
enum ScheduleOutstandingUsageThroughEnum: string
{
    case None = 'none';
    case PauseAt = 'pause_at';
}
