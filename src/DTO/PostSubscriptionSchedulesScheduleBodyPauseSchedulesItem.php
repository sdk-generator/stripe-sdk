<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class PostSubscriptionSchedulesScheduleBodyPauseSchedulesItem extends DTO
{
    #[Length(max: 40)]
    public string $key;

    public PostSubscriptionSchedulesScheduleBodyPauseSchedulesItemPause $pause;

    public string|PostSubscriptionSchedulesScheduleBodyPauseSchedulesItemResumeOption1 $resume;
}
