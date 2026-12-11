<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * Used by:
 * - V1.Invoices.CreatePreview.Post.Subscription_details.Billing_cycle_anchor.Type
 */
enum CycleAnchorEnum: string
{
    case Now = 'now';
    case Timestamp = 'timestamp';
    case Unchanged = 'unchanged';
}
