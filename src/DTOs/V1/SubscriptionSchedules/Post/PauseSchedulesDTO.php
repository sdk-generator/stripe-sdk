<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SubscriptionSchedules\Post;

/**
 * pause_schedules_create_params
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
    public \StripeSDK\DTOs\V1\SubscriptionSchedules\Post\PauseSchedulesItem\SchedulesItemPauseDTO $pause;
    public \StripeSDK\DTOs\V1\SubscriptionSchedules\Post\PauseSchedulesItem\SchedulesItemResumeDTO $resume;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
