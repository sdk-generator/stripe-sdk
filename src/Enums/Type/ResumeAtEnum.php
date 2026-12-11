<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * Used by:
 * - V1.SubscriptionSchedules.Post.Pause_schedulesItem.Resume.Resume_at.Type
 * - V1.SubscriptionSchedules.BySchedule.Post.Pause_schedulesItem.Resume.Resume_at.Type
 */
enum ResumeAtEnum: string
{
    case Duration = 'duration';
    case Now = 'now';
    case Timestamp = 'timestamp';
}
