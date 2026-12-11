<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\BalanceSettings\Post\Payments\Payouts;

/**
 * payout_schedule
 */
final class PayoutsScheduleDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Enums\Interval\PayoutScheduleEnum $interval;
    public \TypedArray\IntegerArray $monthly_payout_days;
    public \StripeSDK\Collections\WeeklyPayoutDaysEnumArray $weekly_payout_days;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'interval' => is_string($value) ? $this->interval = \StripeSDK\Enums\Interval\PayoutScheduleEnum::from($value) : parent::assignMember($name, $value),
            'monthly_payout_days' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\IntegerArray::class, 'int')) !== null ? $this->monthly_payout_days = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
