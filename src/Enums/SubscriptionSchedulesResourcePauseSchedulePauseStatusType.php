<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum SubscriptionSchedulesResourcePauseSchedulePauseStatusType: string
{
    case Error = 'error';
    case Scheduled = 'scheduled';
    case Succeeded = 'succeeded';
}
