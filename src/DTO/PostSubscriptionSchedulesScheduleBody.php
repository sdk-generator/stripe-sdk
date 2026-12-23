<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostSubscriptionSchedulesScheduleBodyPauseSchedules, PostSubscriptionSchedulesScheduleBodyPhases, StringMap
};
use \StripeSDK\Enums\{EndBehavior, ProrationBehavior};

final class PostSubscriptionSchedulesScheduleBody extends DTO
{
    public PostSubscriptionSchedulesScheduleBodyDefaultSettings $default_settings;

    public EndBehavior $end_behavior;

    public StringMap $expand;

    public string|stdClass $metadata;

    public PostSubscriptionSchedulesScheduleBodyPauseSchedules|string $pause_schedules;

    public PostSubscriptionSchedulesScheduleBodyPhases $phases;

    public ProrationBehavior $proration_behavior;
}
