<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule;

use \stdClass;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Collections\V1\SubscriptionSchedules\BySchedule\Post\{PauseSchedules, Phases};
use \StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\DefaultSettings;
use \StripeSDK\Enums\{PortalSubscriptionCancelProrationBehavior, SubscriptionScheduleEndBehavior};

final class Post extends DTO
{
    public DefaultSettings $default_settings;

    public SubscriptionScheduleEndBehavior $end_behavior;

    public StringMap $expand;

    public string|stdClass $metadata;

    public PauseSchedules|string $pause_schedules;

    public Phases $phases;

    public PortalSubscriptionCancelProrationBehavior $proration_behavior;
}
