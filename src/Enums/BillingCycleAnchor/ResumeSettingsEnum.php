<?php

declare(strict_types=1);

namespace StripeSDK\Enums\BillingCycleAnchor;

/**
 * The billing cycle anchor that applies when the subscription is resumed.
 *
 * Used by:
 * - subscription_schedules_resource_pause_schedule_resume_settings.Billing_cycle_anchor
 * - V1.SubscriptionSchedules.Post.Pause_schedulesItem.Resume.Settings.Billing_cycle_anchor
 * - V1.SubscriptionSchedules.BySchedule.Post.Pause_schedulesItem.Resume.Settings.Billing_cycle_anchor
 */
enum ResumeSettingsEnum: string
{
    case ResumeAt = 'resume_at';
    case Unchanged = 'unchanged';
}
