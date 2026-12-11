<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * The type of condition.
 *
 * Used by:
 * - portal_resource_schedule_update_at_period_end_condition.Type
 * - V1.BillingPortal.Configurations.Post.Features.Subscription_update.Schedule_at_period_end.ConditionsItem.Type
 * - V1.BillingPortal.Configurations.ByConfiguration.Post.Features.Subscription_update.Schedule_at_period_end.ConditionsItem.Type
 */
enum EndConditionEnum: string
{
    case DecreasingItemAmount = 'decreasing_item_amount';
    case ShorteningInterval = 'shortening_interval';
}
