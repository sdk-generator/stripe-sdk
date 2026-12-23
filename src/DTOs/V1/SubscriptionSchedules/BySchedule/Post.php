<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule;

use \stdClass;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostSubscriptionSchedulesScheduleBodyPauseSchedules, PostSubscriptionSchedulesScheduleBodyPhases, StringMap
};
use \StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\DefaultSettings;
use \StripeSDK\Enums\V1\SubscriptionSchedules\BySchedule\{PostEndBehavior, PostProrationBehavior};

final class Post extends DTO
{
    public DefaultSettings $default_settings;

    public PostEndBehavior $end_behavior;

    public StringMap $expand;

    public string|stdClass $metadata;

    public PostSubscriptionSchedulesScheduleBodyPauseSchedules|string $pause_schedules;

    public PostSubscriptionSchedulesScheduleBodyPhases $phases;

    public PostProrationBehavior $proration_behavior;
}
