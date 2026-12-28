<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum SubscriptionSchedulesResourcePauseScheduleResumeStatusType: string
{
    case Error = 'error';
    case Pending = 'pending';
    case RequiresAction = 'requires_action';
    case Scheduled = 'scheduled';
    case Succeeded = 'succeeded';
}
