<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * The type of unused time credit behavior.
 *
 * Used by:
 * - subscription_schedules_resource_pause_schedule_unused_time_from.Type
 * - V1.SubscriptionSchedules.Post.Pause_schedulesItem.Pause.Settings.Bill_for.Unused_time_from.Type
 * - V1.SubscriptionSchedules.BySchedule.Post.Pause_schedulesItem.Pause.Settings.Bill_for.Unused_time_from.Type
 */
enum ScheduleUnusedTimeFromEnum: string
{
    case ItemCurrentPeriodStart = 'item_current_period_start';
    case None = 'none';
    case PauseAt = 'pause_at';
}
