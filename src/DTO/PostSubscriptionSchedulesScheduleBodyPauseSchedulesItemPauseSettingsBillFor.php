<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostSubscriptionSchedulesScheduleBodyPauseSchedulesItemPauseSettingsBillFor extends DTO
{
    public PostSubscriptionSchedulesScheduleBodyPauseSchedulesItemPauseSettingsBillForOutstandingUsageThrough $outstanding_usage_through;

    public PostSubscriptionSchedulesScheduleBodyPauseSchedulesItemPauseSettingsBillForUnusedTimeFrom $unused_time_from;
}
