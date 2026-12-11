<?php

declare(strict_types=1);

namespace StripeSDK\Enums\CollectionMethod;

/**
 * Either `charge_automatically`, or `send_invoice`. When charging automatically, Stripe will attempt to pay this invoice using the default source attached to the customer. When sending an invoice, Stripe will email this invoice to the customer with payment instructions.
 *
 * Used by:
 * - invoice.Collection_method
 * - quote.Collection_method
 * - subscription.Collection_method
 * - subscription_schedule_phase_configuration.Collection_method
 * - subscription_schedules_resource_default_settings.Collection_method
 * - V1.Customers.ByCustomer.Subscriptions.Post.Collection_method
 * - V1.Customers.ByCustomer.Subscriptions.BySubscriptionExposedId.Post.Collection_method
 * - V1.Invoices.Get.Query.Collection_method
 * - V1.Invoices.Post.Collection_method
 * - V1.Invoices.CreatePreview.Post.Schedule_details.PhasesItem.Collection_method
 * - V1.Invoices.ByInvoice.Post.Collection_method
 * - V1.Quotes.Post.Collection_method
 * - and 8 more
 */
enum InvoiceEnum: string
{
    case ChargeAutomatically = 'charge_automatically';
    case SendInvoice = 'send_invoice';
}
