<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{BalanceSettingsResourcePayoutScheduleWeeklyPayoutDays, Integers};
use \StripeSDK\Enums\Interval;

final class BalanceSettingsResourcePayoutSchedule extends DTO
{
    public ?Interval $interval;

    public Integers $monthly_payout_days;

    public BalanceSettingsResourcePayoutScheduleWeeklyPayoutDays $weekly_payout_days;
}
