<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Object;

/**
 * String representing the object's type. Objects of the same type share the same value.
 *
 * Used by:
 * - deleted_price.Object
 * - price.Object
 * - subscriptions_resource_billing_schedules_applies_to.Type
 * - V1.Invoices.CreatePreview.Post.Subscription_details.Billing_schedulesItem.Applies_toItem.Type
 * - V1.Subscriptions.Post.Billing_schedulesItem.Applies_toItem.Type
 * - V1.Subscriptions.BySubscriptionExposedId.Post.Billing_schedulesItem.Applies_toItem.Type
 */
enum DeletedPriceEnum: string
{
    case Price = 'price';
}
