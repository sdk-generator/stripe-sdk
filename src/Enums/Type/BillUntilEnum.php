<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * Describes how the billing schedule will determine the end date. Either `duration` or `timestamp`.
 *
 * Used by:
 * - subscriptions_resource_billing_schedules_bill_until.Type
 * - V1.Invoices.CreatePreview.Post.Subscription_details.Billing_schedulesItem.Bill_until.Type
 * - V1.Subscriptions.Post.Billing_schedulesItem.Bill_until.Type
 * - V1.Subscriptions.BySubscriptionExposedId.Post.Billing_schedulesItem.Bill_until.Type
 */
enum BillUntilEnum: string
{
    case Duration = 'duration';
    case Timestamp = 'timestamp';
}
