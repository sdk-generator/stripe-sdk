<?php

declare(strict_types=1);

namespace StripeSDK\Enums\ProrationBehavior;

/**
 * Whether to create prorations when canceling subscriptions. Possible values are `none` and `create_prorations`.
 *
 * Used by:
 * - portal_subscription_cancel.Proration_behavior
 * - portal_subscription_update.Proration_behavior
 * - subscription_schedule_phase_configuration.Proration_behavior
 * - subscription_schedules_resource_pause_schedule_resume_settings.Proration_behavior
 * - V1.BillingPortal.Configurations.Post.Features.Subscription_cancel.Proration_behavior
 * - V1.BillingPortal.Configurations.Post.Features.Subscription_update.Proration_behavior
 * - V1.BillingPortal.Configurations.ByConfiguration.Post.Features.Subscription_cancel.Proration_behavior
 * - V1.BillingPortal.Configurations.ByConfiguration.Post.Features.Subscription_update.Proration_behavior
 * - V1.Customers.ByCustomer.Subscriptions.Post.Proration_behavior
 * - V1.Customers.ByCustomer.Subscriptions.BySubscriptionExposedId.Post.Proration_behavior
 * - V1.Invoices.CreatePreview.Post.Schedule_details.PhasesItem.Proration_behavior
 * - V1.Invoices.CreatePreview.Post.Schedule_details.Proration_behavior
 * - and 12 more
 */
enum SubscriptionCancelEnum: string
{
    case AlwaysInvoice = 'always_invoice';
    case CreateProrations = 'create_prorations';
    case None = 'none';
}
