<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Settings\Payouts;

/**
 * transfer_schedule_specs
 */
final class PayoutsScheduleDTO extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'interval' => [
            'maxLength' => 5000,
        ],
        'weekly_anchor' => [
            'maxLength' => 5000,
        ],
    ];

    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Settings\Payouts\Schedule\DelayDaysDTO $delay_days;
    public \StripeSDK\Enums\Interval\PayoutScheduleEnum $interval {
        set {
            $this->assigning('interval', $value);
            $this->interval = $value;
        }
    }
    public int $monthly_anchor;
    public \TypedArray\IntegerArray $monthly_payout_days;
    public \StripeSDK\Enums\WeeklyAnchorEnum $weekly_anchor {
        set {
            $this->assigning('weekly_anchor', $value);
            $this->weekly_anchor = $value;
        }
    }
    public \StripeSDK\Collections\WeeklyPayoutDaysEnumArray $weekly_payout_days;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'interval' => is_string($value) ? $this->interval = \StripeSDK\Enums\Interval\PayoutScheduleEnum::from($value) : parent::assignMember($name, $value),
            'monthly_anchor' => is_int($value) ? $this->monthly_anchor = $value : parent::assignMember($name, $value),
            'monthly_payout_days' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\IntegerArray::class, 'int')) !== null ? $this->monthly_payout_days = $list : parent::assignMember($name, $value),
            'weekly_anchor' => is_string($value) ? $this->weekly_anchor = \StripeSDK\Enums\WeeklyAnchorEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
