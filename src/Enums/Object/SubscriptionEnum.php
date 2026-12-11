<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Object;

/**
 * String representing the object's type. Objects of the same type share the same value.
 *
 * Used by:
 * - subscription.Object
 * - subscription_schedules_resource_pause_schedule_pause_settings.Type
 * - subscriptions_resource_paused_status_details_public.Type
 * - V1.Invoices.CreatePreview.Post.Subscription_details.Pause.Type
 * - V1.SubscriptionSchedules.Post.Pause_schedulesItem.Pause.Settings.Type
 * - V1.SubscriptionSchedules.BySchedule.Post.Pause_schedulesItem.Pause.Settings.Type
 * - V1.Subscriptions.BySubscription.Pause.Post.Type
 */
enum SubscriptionEnum: string
{
    case Subscription = 'subscription';
}
