<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * Type of flow that the customer will go through.
 *
 * Used by:
 * - portal_flows_flow.Type
 * - V1.BillingPortal.Sessions.Post.Flow_data.Type
 */
enum FlowsFlowEnum: string
{
    case CustomerUpdate = 'customer_update';
    case PaymentMethodUpdate = 'payment_method_update';
    case SubscriptionCancel = 'subscription_cancel';
    case SubscriptionUpdate = 'subscription_update';
    case SubscriptionUpdateConfirm = 'subscription_update_confirm';
}
