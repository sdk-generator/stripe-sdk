<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Determines how to handle debits and credits when pausing.
 *
 * Used by:
 * - subscription_schedules_resource_pause_schedule_pause_settings.Invoicing_behavior
 * - V1.Invoices.CreatePreview.Post.Subscription_details.Pause.Invoicing_behavior
 * - V1.SubscriptionSchedules.Post.Pause_schedulesItem.Pause.Settings.Invoicing_behavior
 * - V1.SubscriptionSchedules.BySchedule.Post.Pause_schedulesItem.Pause.Settings.Invoicing_behavior
 * - V1.Subscriptions.BySubscription.Pause.Post.Invoicing_behavior
 */
enum InvoicingBehaviorEnum: string
{
    case Invoice = 'invoice';
    case PendingInvoiceItem = 'pending_invoice_item';
}
