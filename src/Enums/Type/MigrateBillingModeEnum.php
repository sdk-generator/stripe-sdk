<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * Used by:
 * - V1.Subscriptions.BySubscription.Migrate.Post.Billing_mode.Type
 */
enum MigrateBillingModeEnum: string
{
    case Flexible = 'flexible';
}
