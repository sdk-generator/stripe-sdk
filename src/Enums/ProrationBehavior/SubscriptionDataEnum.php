<?php

declare(strict_types=1);

namespace StripeSDK\Enums\ProrationBehavior;

/**
 * Used by:
 * - V1.Checkout.Sessions.Post.Subscription_data.Proration_behavior
 */
enum SubscriptionDataEnum: string
{
    case CreateProrations = 'create_prorations';
    case None = 'none';
}
