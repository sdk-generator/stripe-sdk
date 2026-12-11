<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Indicates the reason why the invoice was created.
 *
 * * `manual`: Unrelated to a subscription, for example, created via the invoice editor.
 * * `subscription`: No longer in use. Applies to subscriptions from before May 2018 where no distinction was made between updates, cycles, and thresholds.
 * * `subscription_create`: A new subscription was created.
 * * `subscription_cycle`: A subscription advanced into a new period.
 * * `subscription_threshold`: A subscription reached a billing threshold.
 * * `subscription_update`: A subscription was updated.
 * * `upcoming`: Reserved for upcoming invoices created through the Create Preview Invoice API or when an `invoice.upcoming` event is generated for an upcoming invoice on a subscription.
 *
 * Used by:
 * - invoice.Billing_reason
 */
enum BillingReasonEnum: string
{
    case AutomaticPendingInvoiceItemInvoice = 'automatic_pending_invoice_item_invoice';
    case Manual = 'manual';
    case QuoteAccept = 'quote_accept';
    case Subscription = 'subscription';
    case SubscriptionCreate = 'subscription_create';
    case SubscriptionCycle = 'subscription_cycle';
    case SubscriptionThreshold = 'subscription_threshold';
    case SubscriptionUpdate = 'subscription_update';
    case Upcoming = 'upcoming';
}
