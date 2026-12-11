<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Behavior;

/**
 * The payment collection behavior for this subscription while paused.
 *
 * Used by:
 * - subscriptions_resource_pause_collection.Behavior
 * - V1.Customers.ByCustomer.Subscriptions.BySubscriptionExposedId.Post.Pause_collection.Behavior
 * - V1.Subscriptions.BySubscriptionExposedId.Post.Pause_collection.Behavior
 */
enum PauseCollectionEnum: string
{
    case KeepAsDraft = 'keep_as_draft';
    case MarkUncollectible = 'mark_uncollectible';
    case Void_ = 'void';
}
