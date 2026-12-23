<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{BalanceSettingsResourcePayoutScheduleWeeklyPayoutDays, Integers};
use \StripeSDK\Enums\BalanceSettingsResourcePayoutScheduleInterval;

final class BalanceSettingsResourcePayoutSchedule extends DTO
{
    public ?BalanceSettingsResourcePayoutScheduleInterval $interval;

    public Integers $monthly_payout_days;

    public BalanceSettingsResourcePayoutScheduleWeeklyPayoutDays $weekly_payout_days;
}
