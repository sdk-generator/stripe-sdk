<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\PauseSchedulesDTOVariant1Item;

/**
 * pause_schedules_update_params
 */
final class SchedulesDTOVariant1DTO extends \SDKGenerator\Runtime\DTO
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
    public \StripeSDK\DTOs\PauseSchedulesDTOVariant1Item\PauseSchedulesDTOVariant1ItemPauseDTO $pause;
    public \StripeSDK\DTOs\PauseSchedulesDTOVariant1Item\PauseSchedulesDTOVariant1ItemResumeDTO $resume;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'key' => is_string($value) ? $this->key = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
