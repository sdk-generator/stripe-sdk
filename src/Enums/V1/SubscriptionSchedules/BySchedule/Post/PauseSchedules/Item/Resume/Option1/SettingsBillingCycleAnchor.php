<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\SubscriptionSchedules\BySchedule\Post\PauseSchedules\Item\Resume\Option1;

enum SettingsBillingCycleAnchor: string
{
    case ResumeAt = 'resume_at';
    case Unchanged = 'unchanged';
}
