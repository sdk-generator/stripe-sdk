<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostSubscriptionSchedulesScheduleBodyPauseSchedulesItemPause extends DTO
{
    public PostSubscriptionSchedulesScheduleBodyPauseSchedulesItemPausePauseAt $pause_at;

    public PostSubscriptionSchedulesScheduleBodyPauseSchedulesItemPauseSettings $settings;
}
