<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\SubscriptionSchedules\BySchedule\Post\PauseSchedules\Item\Pause;

enum PauseAtType: string
{
    case Now = 'now';
    case Timestamp = 'timestamp';
}
