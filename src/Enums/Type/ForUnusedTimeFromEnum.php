<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * Used by:
 * - V1.Invoices.CreatePreview.Post.Subscription_details.Pause.Bill_for.Unused_time_from.Type
 * - V1.Subscriptions.BySubscription.Pause.Post.Bill_for.Unused_time_from.Type
 */
enum ForUnusedTimeFromEnum: string
{
    case ItemCurrentPeriodStart = 'item_current_period_start';
    case None = 'none';
    case Now = 'now';
}
