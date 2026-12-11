<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * Used by:
 * - V1.SubscriptionSchedules.Post.Pause_schedulesItem.Pause.Pause_at.Type
 * - V1.SubscriptionSchedules.BySchedule.Post.Pause_schedulesItem.Pause.Pause_at.Type
 */
enum PauseAtEnum: string
{
    case Now = 'now';
    case Timestamp = 'timestamp';
}
