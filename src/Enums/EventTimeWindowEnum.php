<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * The time window which meter events have been pre-aggregated for, if any.
 *
 * Used by:
 * - billing.meter.Event_time_window
 * - V1.Billing.Meters.Post.Event_time_window
 * - V1.Billing.Meters.ById.EventSummaries.Get.Query.Value_grouping_window
 */
enum EventTimeWindowEnum: string
{
    case Day = 'day';
    case Hour = 'hour';
}
