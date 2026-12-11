<?php

declare(strict_types=1);

namespace StripeSDK\Enums\BillingCycleAnchor;

/**
 * Possible values are `phase_start` or `automatic`. If `phase_start` then billing cycle anchor of the subscription is set to the start of the phase when entering the phase. If `automatic` then the billing cycle anchor is automatically modified as needed when entering the phase. For more information, see the billing cycle [documentation](https://docs.stripe.com/billing/subscriptions/billing-cycle).
 *
 * Used by:
 * - subscription_schedule_phase_configuration.Billing_cycle_anchor
 * - subscription_schedules_resource_default_settings.Billing_cycle_anchor
 * - V1.Invoices.CreatePreview.Post.Schedule_details.PhasesItem.Billing_cycle_anchor
 * - V1.SubscriptionSchedules.Post.Default_settings.Billing_cycle_anchor
 * - V1.SubscriptionSchedules.Post.PhasesItem.Billing_cycle_anchor
 * - V1.SubscriptionSchedules.BySchedule.Post.Default_settings.Billing_cycle_anchor
 * - V1.SubscriptionSchedules.BySchedule.Post.PhasesItem.Billing_cycle_anchor
 */
enum PhaseConfigurationEnum: string
{
    case Automatic = 'automatic';
    case PhaseStart = 'phase_start';
}
