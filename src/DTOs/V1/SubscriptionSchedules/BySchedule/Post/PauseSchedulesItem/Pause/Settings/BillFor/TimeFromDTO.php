<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\PauseSchedulesItem\Pause\Settings\BillFor;

/**
 * pause_settings_bill_for_unused_time_from_params
 */
final class TimeFromDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Enums\Type\ScheduleUnusedTimeFromEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'type' => is_string($value) ? $this->type = \StripeSDK\Enums\Type\ScheduleUnusedTimeFromEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
