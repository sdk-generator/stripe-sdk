<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\PauseSchedulesItem\Pause\Settings\BillFor;

/**
 * pause_settings_bill_for_outstanding_usage_through_params
 */
final class UsageThroughDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Enums\Type\ScheduleOutstandingUsageThroughEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'type' => is_string($value) ? $this->type = \StripeSDK\Enums\Type\ScheduleOutstandingUsageThroughEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
