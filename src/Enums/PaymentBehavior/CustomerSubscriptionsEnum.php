<?php

declare(strict_types=1);

namespace StripeSDK\Enums\PaymentBehavior;

/**
 * Controls how Stripe handles the first invoice when payment is required and `collection_method=charge_automatically`. Subscriptions with `collection_method=send_invoice` are automatically activated regardless of the first Invoice status.
 *
 * Used by:
 * - V1.Customers.ByCustomer.Subscriptions.Post.Payment_behavior
 * - V1.Customers.ByCustomer.Subscriptions.BySubscriptionExposedId.Post.Payment_behavior
 * - V1.SubscriptionItems.Post.Payment_behavior
 * - V1.SubscriptionItems.ByItem.Delete.Payment_behavior
 * - V1.SubscriptionItems.ByItem.Post.Payment_behavior
 * - V1.Subscriptions.Post.Payment_behavior
 * - V1.Subscriptions.BySubscriptionExposedId.Post.Payment_behavior
 */
enum CustomerSubscriptionsEnum: string
{
    case AllowIncomplete = 'allow_incomplete';
    case DefaultIncomplete = 'default_incomplete';
    case ErrorIfIncomplete = 'error_if_incomplete';
    case PendingIfIncomplete = 'pending_if_incomplete';
}
