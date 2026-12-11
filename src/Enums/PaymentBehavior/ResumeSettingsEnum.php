<?php

declare(strict_types=1);

namespace StripeSDK\Enums\PaymentBehavior;

/**
 * Controls whether Stripe attempts payment on the resumption invoice and how that affects the subscription's status.
 *
 * Used by:
 * - subscription_schedules_resource_pause_schedule_resume_settings.Payment_behavior
 * - V1.SubscriptionSchedules.Post.Pause_schedulesItem.Resume.Settings.Payment_behavior
 * - V1.SubscriptionSchedules.BySchedule.Post.Pause_schedulesItem.Resume.Settings.Payment_behavior
 * - V1.Subscriptions.BySubscription.Resume.Post.Payment_behavior
 */
enum ResumeSettingsEnum: string
{
    case ResumeOnPaymentAttempt = 'resume_on_payment_attempt';
    case ResumeOnPaymentSuccess = 'resume_on_payment_success';
}
