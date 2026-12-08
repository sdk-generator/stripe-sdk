<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SubscriptionSchedules\Post\PauseSchedulesItem;

/**
 * pause_schedule_create_pause_params
 */
final class SchedulesItemPauseDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'pause_at',
    ];

    public \StripeSDK\DTOs\V1\SubscriptionSchedules\Post\PauseSchedulesItem\Pause\PauseAtDTO $pause_at;
    public \StripeSDK\DTOs\V1\SubscriptionSchedules\Post\PauseSchedulesItem\Pause\PauseSettingsDTO $settings;
}
