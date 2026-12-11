<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Used by:
 * - portal_subscription_update.Default_allowed_updatesItem
 * - V1.BillingPortal.Configurations.Post.Features.Subscription_update.Default_allowed_updatesItem
 * - V1.BillingPortal.Configurations.ByConfiguration.Post.Features.Subscription_update.Default_allowed_updatesItem
 */
enum DefaultAllowedUpdatesEnum: string
{
    case Price = 'price';
    case PromotionCode = 'promotion_code';
    case Quantity = 'quantity';
}
