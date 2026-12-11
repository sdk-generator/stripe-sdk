<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * Used by:
 * - V1.Invoices.CreatePreview.Post.Subscription_details.Pause.Bill_for.Outstanding_usage_through.Type
 * - V1.Subscriptions.BySubscription.Pause.Post.Bill_for.Outstanding_usage_through.Type
 */
enum ForOutstandingUsageThroughEnum: string
{
    case None = 'none';
    case Now = 'now';
}
