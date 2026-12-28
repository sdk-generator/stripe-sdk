<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Settings\Payouts;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\IntegerMap;
use \StripeSDK\Collections\V1\Accounts\ByAccount\Post\Settings\Payouts\Schedule\WeeklyPayoutDays;
use \StripeSDK\Enums\BalanceSettingsResourcePayoutScheduleInterval;
use \StripeSDK\Enums\V1\Accounts\ByAccount\Post\Settings\Payouts\ScheduleWeeklyAnchor;

final class Schedule extends DTO
{
    public string|int $delay_days;

    #[Length(max: 5000)]
    public BalanceSettingsResourcePayoutScheduleInterval $interval;

    public int $monthly_anchor;

    public IntegerMap $monthly_payout_days;

    #[Length(max: 5000)]
    public ScheduleWeeklyAnchor $weekly_anchor;

    public WeeklyPayoutDays $weekly_payout_days;
}
