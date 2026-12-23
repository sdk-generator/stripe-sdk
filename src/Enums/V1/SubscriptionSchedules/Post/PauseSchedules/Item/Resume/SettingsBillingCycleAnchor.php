<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\SubscriptionSchedules\Post\PauseSchedules\Item\Resume;

enum SettingsBillingCycleAnchor: string
{
    case ResumeAt = 'resume_at';
    case Unchanged = 'unchanged';
}
