<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\PauseSchedulesItem;

/**
 * pause_schedule_update_pause_params
 */
final class SchedulesItemPauseDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\PauseSchedulesItem\Pause\PauseAtDTO $pause_at;
    public \StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\PauseSchedulesItem\Pause\PauseSettingsDTO $settings;
}
