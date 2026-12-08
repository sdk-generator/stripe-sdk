<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SubscriptionSchedules\Post\PauseSchedulesItem;

/**
 * pause_schedule_create_resume_params
 */
final class SchedulesItemResumeDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'resume_at',
    ];

    public \StripeSDK\DTOs\V1\SubscriptionSchedules\Post\PauseSchedulesItem\Resume\ResumeAtDTO $resume_at;
    public \StripeSDK\DTOs\V1\SubscriptionSchedules\Post\PauseSchedulesItem\Resume\ResumeSettingsDTO $settings;
}
