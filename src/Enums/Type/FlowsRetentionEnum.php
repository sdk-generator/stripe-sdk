<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * Type of retention strategy that will be used.
 *
 * Used by:
 * - portal_flows_retention.Type
 * - V1.BillingPortal.Sessions.Post.Flow_data.Subscription_cancel.Retention.Type
 */
enum FlowsRetentionEnum: string
{
    case CouponOffer = 'coupon_offer';
}
