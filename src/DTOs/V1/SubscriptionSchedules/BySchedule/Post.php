<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule;

use \stdClass;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostSubscriptionSchedulesScheduleBodyPauseSchedules, PostSubscriptionSchedulesScheduleBodyPhases, StringMap
};
use \StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\DefaultSettings;
use \StripeSDK\Enums\{EndBehavior, ProrationBehavior};

final class Post extends DTO
{
    public DefaultSettings $default_settings;

    public EndBehavior $end_behavior;

    public StringMap $expand;

    public string|stdClass $metadata;

    public PostSubscriptionSchedulesScheduleBodyPauseSchedules|string $pause_schedules;

    public PostSubscriptionSchedulesScheduleBodyPhases $phases;

    public ProrationBehavior $proration_behavior;
}
