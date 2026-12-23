<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostSubscriptionSchedulesBodyPauseSchedulesItemPauseSettingsBillFor extends DTO
{
    public PostSubscriptionSchedulesBodyPauseSchedulesItemPauseSettingsBillForOutstandingUsageThrough $outstanding_usage_through;

    public PostSubscriptionSchedulesBodyPauseSchedulesItemPauseSettingsBillForUnusedTimeFrom $unused_time_from;
}
