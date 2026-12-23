<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum SubscriptionSchedulesResourcePauseScheduleResumeSettingsBillingCycleAnchor: string
{
    case ResumeAt = 'resume_at';
    case Unchanged = 'unchanged';
}
