<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\BalanceSettings\Post\Payments\Payouts;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\IntegerMap;
use \StripeSDK\Collections\V1\BalanceSettings\Post\Payments\Payouts\Schedule\WeeklyPayoutDays;
use \StripeSDK\Enums\BalanceSettingsResourcePayoutScheduleInterval;

final class Schedule extends DTO
{
    public BalanceSettingsResourcePayoutScheduleInterval $interval;

    public IntegerMap $monthly_payout_days;

    public WeeklyPayoutDays $weekly_payout_days;
}
