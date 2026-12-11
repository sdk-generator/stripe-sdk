<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post;

/**
 * pause_schedules_update_params
 */
final class PauseSchedulesDTO extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'key' => [
            'maxLength' => 40,
        ],
    ];

    public string $key {
        set {
            $this->assigning('key', $value);
            $this->key = $value;
        }
    }
    public \StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\PauseSchedulesItem\SchedulesItemPauseDTO $pause;
    public \StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\PauseSchedulesItem\SchedulesItemResumeDTO|\SDKGenerator\Runtime\Clear $resume;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
