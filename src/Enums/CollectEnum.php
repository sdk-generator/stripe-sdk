<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * The collect parameter is deprecated. Use `collection_options` instead.
 *
 * Used by:
 * - V1.AccountLinks.Post.Collect
 * - V1.AccountLinks.Post.Collection_options.Fields
 */
enum CollectEnum: string
{
    case CurrentlyDue = 'currently_due';
    case EventuallyDue = 'eventually_due';
}
