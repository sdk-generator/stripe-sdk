<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\SubscriptionSchedules\BySchedule\Post\PauseSchedules\Item\Resume\Option1;

enum ResumeAtType: string
{
    case Duration = 'duration';
    case Now = 'now';
    case Timestamp = 'timestamp';
}
